<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = [
        'name',
        'position',
        'bio',
        'image',
        'email',
        'phone',
        'social_links',
        'order',
        'is_active',
    ];

    protected $casts = [
        'position' => 'array',
        'bio' => 'array',
        'social_links' => 'array',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function getTranslatedPosition(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->position[$locale] ?? $this->position[config('app.fallback_locale')] ?? null;
    }

    public function getTranslatedBio(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->bio[$locale] ?? $this->bio[config('app.fallback_locale')] ?? null;
    }
}
