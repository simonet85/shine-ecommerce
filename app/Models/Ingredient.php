<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'benefits',
        'icon',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Relation many-to-many avec les produits
     */
    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    /**
     * Scope pour les ingrédients actifs
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Obtenir l'icône par défaut si aucune n'est définie
     */
    public function getIconAttribute($value)
    {
        return $value ?: 'fas fa-leaf';
    }
}
