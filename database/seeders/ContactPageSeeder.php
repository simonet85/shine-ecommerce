<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;
use App\Models\PageSection;

class ContactPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer la page contact
        $page = Page::create([
            'slug' => 'contact',
            'title' => 'Contact',
            'hero_title' => 'Contactez-nous',
            'hero_subtitle' => 'Nous sommes là pour vous aider et répondre à toutes vos questions',
            'hero_image' => null,
            'content' => 'Contactez notre équipe pour toute question ou assistance.',
            'cta_text' => 'Nous contacter',
            'cta_url' => '#contact-form',
            'active' => true,
        ]);

        // Créer les sections de la page contact
        $sections = [
            [
                'type' => 'info',
                'title' => 'Informations de contact',
                'content' => 'Notre équipe est disponible pour vous accompagner dans vos besoins.',
                'image' => null,
                'cards' => [
                    [
                        'icon' => 'fas fa-map-marker-alt',
                        'title' => 'Adresse',
                        'description' => '123 Rue de la Beauté, 75001 Paris, France'
                    ],
                    [
                        'icon' => 'fas fa-phone',
                        'title' => 'Téléphone',
                        'description' => '+33 1 23 45 67 89'
                    ],
                    [
                        'icon' => 'fas fa-envelope',
                        'title' => 'Email',
                        'description' => 'contact@arvea-nature.com'
                    ],
                    [
                        'icon' => 'fas fa-clock',
                        'title' => 'Horaires',
                        'description' => 'Lun-Ven: 9h-18h, Sam: 10h-16h'
                    ]
                ],
                'active' => true,
                'order' => 1
            ],
            [
                'type' => 'form',
                'title' => 'Formulaire de contact',
                'content' => 'Envoyez-nous votre message et nous vous répondrons dans les plus brefs délais.',
                'image' => null,
                'cards' => null,
                'active' => true,
                'order' => 2
            ],
            [
                'type' => 'map',
                'title' => 'Notre localisation',
                'content' => 'Retrouvez-nous facilement dans le centre de Paris.',
                'image' => null,
                'cards' => null,
                'active' => true,
                'order' => 3
            ]
        ];

        foreach ($sections as $sectionData) {
            PageSection::create([
                'page_id' => $page->id,
                'type' => $sectionData['type'],
                'title' => $sectionData['title'],
                'content' => $sectionData['content'],
                'image' => $sectionData['image'],
                'cards' => $sectionData['cards'],
                'active' => $sectionData['active'],
                'order' => $sectionData['order'],
            ]);
        }
    }
}
