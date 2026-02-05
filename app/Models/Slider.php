<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'button_text',
        'button_link',
        'order',
        'is_active',
    ];

    protected $casts = [
        'title' => 'array',
        'subtitle' => 'array',
        'description' => 'array',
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

    public function getTranslatedTitle(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->title[$locale] ?? $this->title[config('app.fallback_locale')] ?? null;
    }

    public function getTranslatedSubtitle(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->subtitle[$locale] ?? $this->subtitle[config('app.fallback_locale')] ?? null;
    }

    public function getTranslatedDescription(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->description[$locale] ?? $this->description[config('app.fallback_locale')] ?? null;
    }
}
