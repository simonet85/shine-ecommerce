<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ingredient;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ingredients = [
            [
                'name' => 'Aloe Vera',
                'description' => 'Hydratant et apaisant pour la peau.',
                'benefits' => 'Hydratation, Apaisement, Régénération',
                'icon' => 'fas fa-leaf',
            ],
            [
                'name' => 'Beurre de karité',
                'description' => 'Hydratant et nourrissant pour la peau.',
                'benefits' => 'Hydratation, Nourrissement, Protection',
                'icon' => 'fas fa-seedling',
            ],
            [
                'name' => 'Huile de jojoba',
                'description' => 'Hydratante et régulatrice de sébum.',
                'benefits' => 'Hydratation, Régulation sébum, Anti-acné',
                'icon' => 'fas fa-tint',
            ],
            [
                'name' => 'Huile d\'argan',
                'description' => 'Nourrissante et anti-âge pour la peau.',
                'benefits' => 'Anti-âge, Nourrissement, Élasticité',
                'icon' => 'fas fa-star',
            ],
            [
                'name' => 'Vitamine E',
                'description' => 'Antioxydant et protecteur cutané.',
                'benefits' => 'Antioxydant, Protection, Anti-âge',
                'icon' => 'fas fa-shield-alt',
            ],
            [
                'name' => 'Acide hyaluronique',
                'description' => 'Hydratant et repulpant intense.',
                'benefits' => 'Hydratation, Repulpage, Anti-rides',
                'icon' => 'fas fa-droplet',
            ],
            [
                'name' => 'Niacinamide',
                'description' => 'Apaisant et régulateur de sébum.',
                'benefits' => 'Apaisement, Régulation sébum, Anti-inflammation',
                'icon' => 'fas fa-heart',
            ],
            [
                'name' => 'Peptides',
                'description' => 'Anti-âge et régénérant cellulaire.',
                'benefits' => 'Anti-âge, Régénération, Fermeté',
                'icon' => 'fas fa-dna',
            ],
            [
                'name' => 'Acide salicylique',
                'description' => 'Exfoliant et purifiant.',
                'benefits' => 'Exfoliation, Purification, Anti-acné',
                'icon' => 'fas fa-sparkles',
            ],
            [
                'name' => 'Eau thermale',
                'description' => 'Apaisante et hydratante.',
                'benefits' => 'Apaisement, Hydratation, Calmante',
                'icon' => 'fas fa-water',
            ],
            [
                'name' => 'Huile de rose musquée',
                'description' => 'Régénérante et anti-âge.',
                'benefits' => 'Régénération, Anti-âge, Cicatrisation',
                'icon' => 'fas fa-rose',
            ],
            [
                'name' => 'Vitamine C',
                'description' => 'Antioxydant et éclaircissant.',
                'benefits' => 'Antioxydant, Éclaircissement, Anti-âge',
                'icon' => 'fas fa-sun',
            ],
            [
                'name' => 'Acide glycolique',
                'description' => 'Exfoliant et anti-âge.',
                'benefits' => 'Exfoliation, Anti-âge, Lissage',
                'icon' => 'fas fa-magic',
            ],
            [
                'name' => 'Glycérine',
                'description' => 'Hydratant et humectant.',
                'benefits' => 'Hydratation, Humectant, Douceur',
                'icon' => 'fas fa-hand-holding-water',
            ],
            [
                'name' => 'Panthénol',
                'description' => 'Apaisant et réparateur.',
                'benefits' => 'Apaisement, Réparation, Hydratation',
                'icon' => 'fas fa-band-aid',
            ],
        ];

        foreach ($ingredients as $ingredient) {
            Ingredient::create($ingredient);
        }

        $this->command->info('Ingrédients créés avec succès !');
    }
}
