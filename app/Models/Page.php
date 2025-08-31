<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'content',
        'cta_text',
        'cta_url',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Get page by slug
     */
    public static function findBySlug(string $slug)
    {
        return static::where('slug', $slug)->where('active', true)->first();
    }

    /**
     * Relationship with sections
     */
    public function sections()
    {
        return $this->hasMany(PageSection::class)->orderBy('order');
    }

    /**
     * Get active sections
     */
    public function activeSections()
    {
        return $this->sections()->where('active', true);
    }
}
