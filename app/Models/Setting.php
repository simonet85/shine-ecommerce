<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label',
        'description',
        'is_public',
        'sort_order'
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'sort_order' => 'integer',
    ];

    // Groupes de paramètres
    const GROUPS = [
        'identity' => 'Identité du site',
        'contact' => 'Informations de contact',
        'social' => 'Réseaux sociaux',
        'footer' => 'Pied de page',
        'seo' => 'Optimisation SEO',
        'business' => 'Informations commerciales',
        'technical' => 'Paramètres techniques'
    ];

    // Types de paramètres
    const TYPES = [
        'text' => 'Texte simple',
        'textarea' => 'Zone de texte',
        'image' => 'Image',
        'url' => 'URL',
        'email' => 'Email',
        'phone' => 'Téléphone',
        'boolean' => 'Oui/Non',
        'select' => 'Sélection',
        'color' => 'Couleur',
        'number' => 'Nombre'
    ];

    /**
     * Obtenir la valeur d'un paramètre
     */
    public static function getValue(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Définir la valeur d'un paramètre
     */
    public static function setValue(string $key, $value): bool
    {
        $setting = static::where('key', $key)->first();
        
        if ($setting) {
            $setting->update(['value' => $value]);
            return true;
        }
        
        return false;
    }

    /**
     * Obtenir tous les paramètres groupés
     */
    public static function getGrouped(): array
    {
        return static::orderBy('sort_order')
            ->get()
            ->groupBy('group')
            ->toArray();
    }

    /**
     * Obtenir les paramètres publics (pour le frontend)
     */
    public static function getPublic(): array
    {
        return static::where('is_public', true)
            ->pluck('value', 'key')
            ->toArray();
    }

    /**
     * Obtenir les paramètres par groupe
     */
    public static function getByGroup(string $group): array
    {
        return static::where('group', $group)
            ->orderBy('sort_order')
            ->get()
            ->toArray();
    }

    /**
     * Vérifier si un paramètre existe
     */
    public static function has(string $key): bool
    {
        return static::where('key', $key)->exists();
    }

    /**
     * Obtenir l'URL d'une image
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->type === 'image' && $this->value) {
            return asset('storage/' . $this->value);
        }
        return null;
    }

    /**
     * Scope pour les paramètres publics
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope pour un groupe spécifique
     */
    public function scopeGroup($query, string $group)
    {
        return $query->where('group', $group);
    }
}
