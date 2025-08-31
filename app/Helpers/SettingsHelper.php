<?php

namespace App\Helpers;

class SettingsHelper
{
    /**
     * Obtenir l'icône pour un groupe
     */
    public static function getGroupIcon(string $group): string
    {
        return match($group) {
            'identity' => 'image',
            'contact' => 'phone',
            'social' => 'share-alt',
            'footer' => 'shoe-prints',
            'copyright' => 'copyright',
            'general' => 'info-circle',
            'seo' => 'search',
            'business' => 'briefcase',
            'technical' => 'cogs',
            'pages' => 'file-alt',
            default => 'cog'
        };
    }

    /**
     * Obtenir la couleur pour un groupe
     */
    public static function getGroupColor(string $group): string
    {
        return match($group) {
            'identity' => 'brown',
            'contact' => 'purple',
            'social' => 'pink',
            'footer' => 'orange',
            'copyright' => 'gray',
            'general' => 'blue',
            'seo' => 'indigo',
            'business' => 'blue',
            'technical' => 'gray',
            'pages' => 'green',
            default => 'gray'
        };
    }

    /**
     * Obtenir la description pour un groupe
     */
    public static function getGroupDescription(string $group): string
    {
        return match($group) {
            'identity' => 'Logo, titre et identité visuelle de votre site',
            'contact' => 'Informations de contact de votre entreprise',
            'social' => 'Liens vers vos réseaux sociaux',
            'footer' => 'Contenu du pied de page et copyright',
            'copyright' => 'Informations de copyright et légales',
            'general' => 'Paramètres généraux du site',
            'seo' => 'Métadonnées pour les moteurs de recherche',
            'business' => 'Informations commerciales et légales',
            'technical' => 'Paramètres techniques du site',
            'pages' => 'Paramètres d\'affichage des pages du site',
            default => 'Paramètres généraux'
        };
    }

    /**
     * Obtenir l'icône pour un type de paramètre
     */
    public static function getTypeIcon(string $type): string
    {
        return match($type) {
            'image' => 'image',
            'text' => 'font',
            'textarea' => 'align-left',
            'email' => 'envelope',
            'url' => 'link',
            'phone' => 'phone',
            'boolean' => 'toggle-on',
            'number' => 'hashtag',
            'color' => 'palette',
            'select' => 'list',
            default => 'cog'
        };
    }

    /**
     * Obtenir le type d'input HTML pour un type de paramètre
     */
    public static function getInputType(string $type): string
    {
        return match($type) {
            'email' => 'email',
            'url' => 'url',
            'phone' => 'tel',
            'number' => 'number',
            'color' => 'color',
            default => 'text'
        };
    }
}
