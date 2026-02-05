<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'client',
        'category',
        'project_date',
        'project_url',
        'image',
        'gallery',
        'order',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'title' => 'array',
        'description' => 'array',
        'content' => 'array',
        'gallery' => 'array',
        'project_date' => 'date',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $title = is_array($model->title) ? ($model->title['en'] ?? $model->title['id'] ?? '') : $model->title;
                $model->slug = Str::slug($title);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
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

    public function getTranslatedDescription(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->description[$locale] ?? $this->description[config('app.fallback_locale')] ?? null;
    }

    public function getTranslatedContent(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->content[$locale] ?? $this->content[config('app.fallback_locale')] ?? null;
    }
}
