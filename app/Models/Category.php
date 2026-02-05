<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'order',
        'is_active',
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $name = is_array($model->name) ? ($model->name['en'] ?? $model->name['id'] ?? '') : $model->name;
                $model->slug = Str::slug($name);
            }
        });
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function getTranslatedName(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->name[$locale] ?? $this->name[config('app.fallback_locale')] ?? null;
    }

    public function getTranslatedDescription(string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();
        return $this->description[$locale] ?? $this->description[config('app.fallback_locale')] ?? null;
    }
}
