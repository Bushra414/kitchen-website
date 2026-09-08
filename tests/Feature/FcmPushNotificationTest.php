<?php

namespace Tests\Feature;

use App\Models\FcmToken;
use App\Models\PushNotification;
use App\Models\User;
use App\Services\FcmService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FcmPushNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'customer']);
    }

    public function test_can_register_fcm_token_as_guest(): void
    {
        $token = 'test-fcm-token-guest-' . uniqid();

        $response = $this->postJson(route('api.fcm.register'), [
            'token' => $token,
            'device_type' => 'web',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('fcm_tokens', [
            'token' => $token,
            'user_id' => null,
            'device_type' => 'web',
        ]);
    }

    public function test_can_register_fcm_token_as_authenticated_user(): void
    {
        $user = User::factory()->create();
        $token = 'test-fcm-token-auth-' . uniqid();

        $response = $this->actingAs($user)->postJson(route('api.fcm.register'), [
            'token' => $token,
            'device_type' => 'mobile',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('fcm_tokens', [
            'token' => $token,
            'user_id' => $user->id,
            'device_type' => 'mobile',
        ]);
    }

    public function test_can_unregister_fcm_token(): void
    {
        $token = 'test-fcm-token-unregister-' . uniqid();
        FcmToken::create([
            'token' => $token,
            'device_type' => 'web',
        ]);

        $this->assertDatabaseHas('fcm_tokens', ['token' => $token]);

        $response = $this->postJson(route('api.fcm.unregister'), [
            'token' => $token,
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('fcm_tokens', ['token' => $token]);
    }

    public function test_can_fetch_notifications_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        PushNotification::create([
            'user_id' => $user->id,
            'title' => 'Test Notification 1',
            'body' => 'Your order is on the way',
            'is_read' => false,
        ]);

        PushNotification::create([
            'user_id' => $user->id,
            'title' => 'Test Notification 2',
            'body' => 'Order Delivered',
            'is_read' => true,
        ]);

        $response = $this->actingAs($user)->getJson(route('api.notifications.get'));

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'unread_count' => 1,
            ])
            ->assertJsonCount(2, 'notifications');
    }

    public function test_can_mark_notification_as_read(): void
    {
        $user = User::factory()->create();

        $notification = PushNotification::create([
            'user_id' => $user->id,
            'title' => 'Unread Notice',
            'body' => 'Please check order',
            'is_read' => false,
        ]);

        $this->assertFalse($notification->is_read);

        $response = $this->actingAs($user)->postJson(route('api.notifications.read', $notification->id));

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertTrue($notification->fresh()->is_read);
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_can_mark_all_notifications_as_read(): void
    {
        $user = User::factory()->create();

        PushNotification::create([
            'user_id' => $user->id,
            'title' => 'Notice 1',
            'body' => 'Body 1',
            'is_read' => false,
        ]);

        PushNotification::create([
            'user_id' => $user->id,
            'title' => 'Notice 2',
            'body' => 'Body 2',
            'is_read' => false,
        ]);

        $response = $this->actingAs($user)->postJson(route('api.notifications.read-all'));

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertEquals(0, PushNotification::where('user_id', $user->id)->where('is_read', false)->count());
    }

    public function test_admin_can_trigger_test_push(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->postJson(route('admin.fcm.test'));

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('push_notifications', [
            'user_id' => null,
        ]);
    }

    public function test_fcm_service_generates_valid_oauth_access_token(): void
    {
        $service = app(FcmService::class);
        $token = $service->getAccessToken();

        $this->assertNotEmpty($token);
        $this->assertIsString($token);
    }
}
