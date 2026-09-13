<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /**
     * Get a setting value by key with cache support.
     */
    public static function get(string $key, $default = null)
    {
        try {
            return Cache::rememberForever("app_setting_{$key}", function () use ($key, $default) {
                $setting = static::where('key', $key)->first();
                return $setting !== null ? $setting->value : $default;
            });
        } catch (\Exception $e) {
            return $default;
        }
    }

    /**
     * Set a setting value and update cache.
     */
    public static function set(string $key, $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value]
        );

        Cache::forget("app_setting_{$key}");
    }
}
