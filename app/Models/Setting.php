<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    /**
     * Get setting value by key
     */
    public static function getValue(string $key, string $locale = null, $default = null)
    {
        $setting = self::where('key', $key)->first();
        
        if (!$setting) {
            return $default;
        }

        $value = $setting->value;

        if (is_array($value) && $locale) {
            return $value[$locale] ?? $value[config('app.fallback_locale')] ?? $default;
        }

        return $value ?? $default;
    }

    /**
     * Set setting value by key
     */
    public static function setValue(string $key, $value, string $type = 'text', string $group = 'general'): self
    {
        return self::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type, 'group' => $group]
        );
    }
}
