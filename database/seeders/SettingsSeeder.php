<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Identité du site
            [
                'key' => 'site_logo',
                'value' => null,
                'type' => 'image',
                'group' => 'identity',
                'label' => 'Logo du site',
                'description' => 'Logo principal de votre site',
                'is_public' => true,
                'sort_order' => 1
            ],
            [
                'key' => 'site_title',
                'value' => 'Arvéa Nature',
                'type' => 'text',
                'group' => 'identity',
                'label' => 'Titre du site',
                'description' => 'Nom de votre entreprise',
                'is_public' => true,
                'sort_order' => 2
            ],
            [
                'key' => 'site_subtitle',
                'value' => 'Votre boutique nature et bien-être',
                'type' => 'text',
                'group' => 'identity',
                'label' => 'Sous-titre',
                'description' => 'Description courte de votre site',
                'is_public' => true,
                'sort_order' => 3
            ],
            
            // Contact
            [
                'key' => 'contact_email',
                'value' => 'contact@arvea-nature.com',
                'type' => 'email',
                'group' => 'contact',
                'label' => 'Email de contact',
                'description' => 'Adresse email principale',
                'is_public' => true,
                'sort_order' => 1
            ],
            [
                'key' => 'contact_phone',
                'value' => '+225 0123456789',
                'type' => 'phone',
                'group' => 'contact',
                'label' => 'Téléphone',
                'description' => 'Numéro de téléphone principal',
                'is_public' => true,
                'sort_order' => 2
            ],
            [
                'key' => 'contact_address',
                'value' => 'Abidjan, Côte d\'Ivoire',
                'type' => 'textarea',
                'group' => 'contact',
                'label' => 'Adresse',
                'description' => 'Adresse complète de votre entreprise',
                'is_public' => true,
                'sort_order' => 3
            ],
            
            // Réseaux sociaux
            [
                'key' => 'social_facebook',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'label' => 'Facebook',
                'description' => 'Lien vers votre page Facebook',
                'is_public' => true,
                'sort_order' => 1
            ],
            [
                'key' => 'social_instagram',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'label' => 'Instagram',
                'description' => 'Lien vers votre compte Instagram',
                'is_public' => true,
                'sort_order' => 2
            ],
            [
                'key' => 'social_youtube',
                'value' => null,
                'type' => 'url',
                'group' => 'social',
                'label' => 'YouTube',
                'description' => 'Lien vers votre chaîne YouTube',
                'is_public' => true,
                'sort_order' => 3
            ],
            
            // Footer
            [
                'key' => 'footer_title',
                'value' => 'Arvéa',
                'type' => 'text',
                'group' => 'footer',
                'label' => 'Titre du footer',
                'description' => 'Titre affiché dans le pied de page',
                'is_public' => true,
                'sort_order' => 1
            ],
            [
                'key' => 'footer_description',
                'value' => 'Votre partenaire nature et bien-être',
                'type' => 'textarea',
                'group' => 'footer',
                'label' => 'Description du footer',
                'description' => 'Description dans le pied de page',
                'is_public' => true,
                'sort_order' => 2
            ],
            [
                'key' => 'copyright_text',
                'value' => '© 2024 Arvéa Nature. Tous droits réservés.',
                'type' => 'text',
                'group' => 'footer',
                'label' => 'Copyright',
                'description' => 'Texte de copyright',
                'is_public' => true,
                'sort_order' => 3
            ],
            
            // SEO
            [
                'key' => 'meta_description',
                'value' => 'Découvrez nos produits naturels et bio pour votre bien-être quotidien',
                'type' => 'textarea',
                'group' => 'seo',
                'label' => 'Description SEO',
                'description' => 'Description pour les moteurs de recherche',
                'is_public' => true,
                'sort_order' => 1
            ],
            [
                'key' => 'meta_keywords',
                'value' => 'nature, bio, bien-être, produits naturels',
                'type' => 'text',
                'group' => 'seo',
                'label' => 'Mots-clés SEO',
                'description' => 'Mots-clés pour le référencement',
                'is_public' => true,
                'sort_order' => 2
            ],
            
            // Pages
            [
                'key' => 'show_team_on_about',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'pages',
                'label' => 'Afficher l\'équipe sur la page À propos',
                'description' => 'Activez cette option pour afficher les membres de l\'équipe sur la page À propos',
                'is_public' => true,
                'sort_order' => 1
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
