<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'type',
        'title',
        'content',
        'image',
        'cards',
        'active',
        'order',
    ];

    protected $casts = [
        'cards' => 'array',
        'active' => 'boolean',
    ];

    /**
     * Relationship with page
     */
    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * Get cards as array
     */
    public function getCardsAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    /**
     * Set cards as JSON
     */
    public function setCardsAttribute($value)
    {
        $this->attributes['cards'] = json_encode($value);
    }
}
