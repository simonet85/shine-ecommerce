<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;
use App\Models\PageSection;

class PagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Page Accueil
        $homePage = Page::updateOrCreate(
            ['slug' => 'home'],
            [
                'title' => 'Accueil',
                'hero_title' => 'Découvrez Nos Produits',
                'hero_subtitle' => 'Explorez notre collection de cosmétiques luxueux, conçus pour améliorer votre beauté naturelle.',
                'hero_image' => null,
                'content' => 'Bienvenue chez Arvéa Nature, votre destination pour des cosmétiques naturels premium.',
                'cta_text' => 'Découvrir nos produits',
                'cta_url' => '/shop',
                'active' => true,
            ]
        );

        // Page Shop
        $shopPage = Page::updateOrCreate(
            ['slug' => 'shop'],
            [
                'title' => 'Boutique',
                'hero_title' => 'Notre Collection',
                'hero_subtitle' => 'Découvrez notre gamme complète de cosmétiques naturels et premium.',
                'hero_image' => null,
                'content' => 'Explorez notre collection de produits de beauté naturels.',
                'cta_text' => null,
                'cta_url' => null,
                'active' => true,
            ]
        );

        // Page À Propos
        $aboutPage = Page::updateOrCreate(
            ['slug' => 'about'],
            [
                'title' => 'À Propos',
                'hero_title' => 'À Propos d\'Arvéa Nature',
                'hero_subtitle' => 'Découvrez notre histoire et nos valeurs',
                'hero_image' => null,
                'content' => 'Arvéa Nature est née de la passion pour la beauté naturelle et le bien-être.',
                'cta_text' => null,
                'cta_url' => null,
                'active' => true,
            ]
        );

        // Sections pour la page À Propos
        $this->createAboutSections($aboutPage);
    }

    private function createAboutSections(Page $page)
    {
        // Section Notre Histoire
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'type' => 'story'],
            [
                'title' => 'Notre Histoire',
                'content' => 'Fondée en 2020, Arvéa Nature est née de la vision d\'offrir des cosmétiques naturels de qualité exceptionnelle. Notre équipe de passionnés travaille sans relâche pour sélectionner les meilleurs ingrédients naturels et créer des formulations innovantes qui respectent votre peau et l\'environnement.',
                'image' => null,
                'active' => true,
                'order' => 1,
            ]
        );

        // Section Nos Valeurs
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'type' => 'values'],
            [
                'title' => 'Nos Valeurs',
                'content' => 'Chez Arvéa Nature, nous nous engageons à respecter des valeurs fondamentales qui guident chacune de nos décisions.',
                'image' => null,
                'cards' => [
                    [
                        'icon' => 'fas fa-leaf',
                        'title' => 'Naturalité',
                        'description' => 'Nous utilisons uniquement des ingrédients naturels et biologiques, sans compromis sur la qualité.'
                    ],
                    [
                        'icon' => 'fas fa-heart',
                        'title' => 'Bienveillance',
                        'description' => 'Chaque produit est conçu avec amour et attention, pour prendre soin de vous et de votre peau.'
                    ],
                    [
                        'icon' => 'fas fa-globe',
                        'title' => 'Durabilité',
                        'description' => 'Nous nous engageons pour un avenir plus vert avec des emballages écologiques et des pratiques durables.'
                    ]
                ],
                'active' => true,
                'order' => 2,
            ]
        );

        // Section Notre Équipe
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'type' => 'team'],
            [
                'title' => 'Notre Équipe',
                'content' => 'Une équipe passionnée de professionnels dédiés à votre beauté et votre bien-être.',
                'image' => null,
                'cards' => [
                    [
                        'photo' => null,
                        'name' => 'Marie Dubois',
                        'job_title' => 'Fondatrice & CEO',
                        'description' => 'Passionnée de cosmétiques naturels, Marie a créé Arvéa Nature avec la vision d\'offrir des produits de qualité exceptionnelle.'
                    ],
                    [
                        'photo' => null,
                        'name' => 'Sophie Martin',
                        'job_title' => 'Directrice R&D',
                        'description' => 'Experte en formulation cosmétique, Sophie développe nos produits avec des ingrédients naturels innovants.'
                    ],
                    [
                        'photo' => null,
                        'name' => 'Emma Rousseau',
                        'job_title' => 'Responsable Marketing',
                        'description' => 'Emma s\'assure que chaque produit raconte une histoire et répond aux besoins de nos clients.'
                    ]
                ],
                'active' => true,
                'order' => 3,
            ]
        );

        // Section Rejoignez l'Aventure
        PageSection::updateOrCreate(
            ['page_id' => $page->id, 'type' => 'adventure'],
            [
                'title' => 'Rejoignez l\'Aventure Arvéa',
                'content' => 'Découvrez notre univers de beauté naturelle et rejoignez notre communauté de passionnés. Ensemble, créons un avenir plus beau et plus durable.',
                'image' => null,
                'active' => true,
                'order' => 4,
            ]
        );
    }
}


