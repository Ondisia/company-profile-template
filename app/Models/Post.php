<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'meta_title',
        'meta_description',
        'views',
        'is_published',
        'is_featured',
        'published_at',
    ];

    protected $casts = [
        'title' => 'array',
        'excerpt' => 'array',
        'content' => 'array',
        'meta_title' => 'array',
        'meta_description' => 'array',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }

    public function getTranslatedTitle(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->title[$locale] ?? $this->title[config('app.fallback_locale')] ?? null;
    }

    public function getTranslatedExcerpt(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->excerpt[$locale] ?? $this->excerpt[config('app.fallback_locale')] ?? null;
    }

    public function getTranslatedContent(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->content[$locale] ?? $this->content[config('app.fallback_locale')] ?? null;
    }

    public function getTranslatedMetaTitle(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->meta_title[$locale] ?? $this->meta_title[config('app.fallback_locale')] ?? null;
    }

    public function getTranslatedMetaDescription(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->meta_description[$locale] ?? $this->meta_description[config('app.fallback_locale')] ?? null;
    }
}
