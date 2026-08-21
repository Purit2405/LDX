<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'featured_image',

        'is_active',

        // SEO
        'seo_title',
        'meta_description',
        'og_image',
        'canonical_url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Scope
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /*
    |--------------------------------------------------------------------------
    | SEO Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * SEO Title
     *
     * ถ้าไม่ได้กรอก SEO Title
     * ให้ใช้ Title ของ News แทน
     */
    public function getSeoTitleAttribute($value): string
    {
        return $value ?: $this->title;
    }

    /**
     * Meta Description
     *
     * ถ้าไม่ได้กรอก Meta Description
     * ให้สร้างจาก Content อัตโนมัติ
     */
    public function getMetaDescriptionAttribute($value): string
    {
        if ($value) {
            return $value;
        }

        return str($this->content)
            ->stripTags()
            ->limit(160);
    }

    /**
     * OG Image
     *
     * ถ้าไม่ได้กำหนด OG Image
     * ให้ใช้ Featured Image
     */
    public function getOgImageAttribute($value): ?string
    {
        return $value ?: $this->featured_image;
    }
}