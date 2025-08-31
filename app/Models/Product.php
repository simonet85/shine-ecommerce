<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'skin_types',
        'featured_types',
        'price',
        'stock',
        'image_path',
        'active',
        'featured',
        'free_shipping',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'active' => 'boolean',
        'featured' => 'boolean',
        'free_shipping' => 'boolean',
        'skin_types' => 'array',
        'featured_types' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relation many-to-many avec les ingrédients
     */
    public function ingredientRelations()
    {
        return $this->belongsToMany(Ingredient::class);
    }
}
