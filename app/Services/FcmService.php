<?php

namespace App\Services;

use App\Models\FcmToken;
use App\Models\PushNotification;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmService
{
    protected ?string $projectId;
    protected ?string $credentialsPath;

    public function __construct()
    {
        $this->projectId = config('services.firebase.project_id', env('FIREBASE_PROJECT_ID', 'kitchen-store-47fe2'));
        $credentialsFile = config('services.firebase.credentials', env('FIREBASE_CREDENTIALS', 'storage/app/firebase/service-account.json'));

        $this->credentialsPath = file_exists($credentialsFile)
            ? $credentialsFile
            : base_path($credentialsFile);
    }

    /**
     * Get or refresh Google OAuth2 access token for Firebase Cloud Messaging HTTP v1.
     */
    public function getAccessToken(): ?string
    {
        return Cache::remember('fcm_google_oauth_token', 3000, function () {
            if (!file_exists($this->credentialsPath)) {
                Log::error("FCM Credentials file not found at: {$this->credentialsPath}");
                return null;
            }

            $serviceAccount = json_decode(file_get_contents($this->credentialsPath), true);
            if (!$serviceAccount || empty($serviceAccount['private_key']) || empty($serviceAccount['client_email'])) {
                Log::error("FCM Credentials file is invalid or missing private_key/client_email.");
                return null;
            }

            $now = time();
            $header = rtrim(strtr(base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT'])), '+/', '-_'), '=');
            $payload = rtrim(strtr(base64_encode(json_encode([
                'iss' => $serviceAccount['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud' => $serviceAccount['token_uri'] ?? 'https://oauth2.googleapis.com/token',
                'exp' => $now + 3600,
                'iat' => $now,
            ])), '+/', '-_'), '=');

            $unsignedToken = $header . '.' . $payload;
            $signature = '';
            $privateKey = openssl_get_privatekey($serviceAccount['private_key']);

            if (!$privateKey) {
                Log::error("FCM could not parse private key.");
                return null;
            }

            openssl_sign($unsignedToken, $signature, $privateKey, OPENSSL_ALGO_SHA256);
            $signedJwt = $unsignedToken . '.' . rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

            $response = Http::asForm()->post($serviceAccount['token_uri'] ?? 'https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $signedJwt,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['access_token'] ?? null;
            }

            Log::error("Failed to exchange FCM OAuth2 token: " . $response->body());
            return null;
        });
    }

    /**
     * Register or update an FCM token in database.
     * Uses SHA-256 hash for secure uniqueness lookup while storing encrypted token.
     */
    public function registerToken(?int $userId, string $token, string $deviceType = 'web'): FcmToken
    {
        $tokenHash = hash('sha256', $token);

        return FcmToken::updateOrCreate(
            ['token_hash' => $tokenHash],
            [
                'user_id' => $userId,
                'token' => $token, // Encrypted automatically via model cast
                'device_type' => $deviceType,
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Remove an FCM token from database.
     */
    public function unregisterToken(string $token): bool
    {
        $tokenHash = hash('sha256', $token);
        return (bool) FcmToken::where('token_hash', $tokenHash)->delete();
    }

    /**
     * Send push notification to a specific FCM device token.
     */
    public function sendToToken(
        string $token,
        string $title,
        string $body,
        array $data = [],
        ?string $icon = null,
        ?string $clickUrl = null
    ): bool {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            Log::warning("Cannot send FCM message: Unable to obtain OAuth2 access token.");
            return false;
        }

        $url = "https://fcm.googleapis.com/v1/projects/{$this->projectId}/messages:send";

        // Convert all data values to string for FCM payload compatibility
        $stringData = [];
        foreach ($data as $k => $v) {
            $stringData[(string) $k] = is_array($v) ? json_encode($v) : (string) $v;
        }
        $stringData['title'] = $title;
        $stringData['body'] = $body;
        if ($clickUrl) {
            $stringData['click_url'] = $clickUrl;
        }

        $messagePayload = [
            'token' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
            ],
            'data' => $stringData,
            'webpush' => [
                'headers' => [
                    'Urgency' => 'high',
                ],
                'notification' => [
                    'title' => $title,
                    'body' => $body,
                    'icon' => $icon ?? asset('favicon.ico'),
                    'badge' => asset('favicon.ico'),
                    'requireInteraction' => true,
                    'tag' => 'ebadah-' . time(),
                ],
            ],
        ];

        if ($clickUrl) {
            $messagePayload['webpush']['fcm_options'] = [
                'link' => $clickUrl,
            ];
        }

        try {
            $response = Http::withToken($accessToken)
                ->withHeaders(['Content-Type' => 'application/json; UTF-8'])
                ->post($url, ['message' => $messagePayload]);

            if ($response->successful()) {
                return true;
            }

            $resBody = $response->json();
            $errorCode = $resBody['error']['status'] ?? '';
            $errorDetails = $resBody['error']['message'] ?? $response->body();

            // Auto-clean stale or invalid tokens
            $maskedToken = substr($token, 0, 8) . '...' . substr($token, -6);
            if (in_array($errorCode, ['UNREGISTERED', 'INVALID_ARGUMENT']) || $response->status() === 404) {
                Log::info("Removing stale/unregistered FCM token [{$maskedToken}]");
                $this->unregisterToken($token);
            } else {
                Log::warning("FCM send error for [{$maskedToken}] [{$response->status()}]: {$errorDetails}");
            }

            return false;
        } catch (Exception $e) {
            Log::error("Exception sending FCM notification: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send push notification to a specific User across all registered devices.
     */
    public function sendToUser(
        User $user,
        string $title,
        string $body,
        array $data = [],
        ?string $icon = null,
        ?string $clickUrl = null
    ): int {
        // Record in push_notifications table
        PushNotification::create([
            'user_id' => $user->id,
            'title' => $title,
            'body' => $body,
            'icon' => $icon,
            'click_url' => $clickUrl,
            'data' => $data,
            'is_read' => false,
        ]);

        $tokens = $user->fcmTokens()->pluck('token')->toArray();
        $successCount = 0;

        foreach ($tokens as $token) {
            if ($this->sendToToken($token, $title, $body, $data, $icon, $clickUrl)) {
                $successCount++;
            }
        }

        return $successCount;
    }

    /**
     * Send push notification to all Administrators.
     */
    public function sendToAdmins(
        string $title,
        string $body,
        array $data = [],
        ?string $icon = null,
        ?string $clickUrl = null
    ): int {
        // Record global admin push notification
        PushNotification::create([
            'user_id' => null, // null means store-wide admin notification
            'title' => $title,
            'body' => $body,
            'icon' => $icon,
            'click_url' => $clickUrl,
            'data' => $data,
            'is_read' => false,
        ]);

        // Find tokens for users with admin or super_admin role or null user_id (admin browser tokens)
        $adminUserIds = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['admin', 'super_admin']);
        })->pluck('id')->toArray();

        $tokens = FcmToken::where(function ($query) use ($adminUserIds) {
            if (!empty($adminUserIds)) {
                $query->whereIn('user_id', $adminUserIds)
                      ->orWhereNull('user_id');
            } else {
                $query->whereNull('user_id');
            }
        })->pluck('token')->unique()->toArray();

        $successCount = 0;
        foreach ($tokens as $token) {
            if ($this->sendToToken($token, $title, $body, $data, $icon, $clickUrl)) {
                $successCount++;
            }
        }

        return $successCount;
    }

    /**
     * Broadcast push notification to ALL registered tokens.
     */
    public function sendBroadcast(
        string $title,
        string $body,
        array $data = [],
        ?string $icon = null,
        ?string $clickUrl = null
    ): int {
        PushNotification::create([
            'user_id' => null,
            'title' => $title,
            'body' => $body,
            'icon' => $icon,
            'click_url' => $clickUrl,
            'data' => $data,
            'is_read' => false,
        ]);

        $tokens = FcmToken::pluck('token')->unique()->toArray();
        $successCount = 0;

        foreach ($tokens as $token) {
            if ($this->sendToToken($token, $title, $body, $data, $icon, $clickUrl)) {
                $successCount++;
            }
        }

        return $successCount;
    }
}
