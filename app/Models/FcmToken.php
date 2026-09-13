<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FcmToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'token_hash',
        'token',
        'device_type',
    ];

    /**
     * Encrypt the raw token at rest using Laravel AES-256-CBC/GCM encryption.
     */
    protected $casts = [
        'token' => 'encrypted',
    ];

    /**
     * Hide tokens and hashes from JSON serialization.
     */
    protected $hidden = [
        'token',
        'token_hash',
    ];

    /**
     * User owning this token (null if anonymous/guest admin device).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
