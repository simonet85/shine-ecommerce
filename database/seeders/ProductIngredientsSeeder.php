<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductIngredientsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();

        foreach ($products as $product) {
            // Données d'exemple pour les ingrédients
            $ingredientsExamples = [
                'Aloe vera, Huile de jojoba, Vitamine E, Beurre de karité, Huile d\'argan',
                'Eau thermale, Acide hyaluronique, Niacinamide, Peptides, Acide salicylique',
                'Huile de coco, Beurre de cacao, Cire d\'abeille, Huile essentielle de lavande',
                'Gel d\'aloe vera, Huile de rose musquée, Vitamine C, Acide glycolique',
                'Eau purifiée, Glycérine, Panthénol, Allantoïne, Acide lactique',
                'Huile de graines de tournesol, Beurre de mangue, Vitamine A, Rétinol',
                'Eau de rose, Acide hyaluronique, Peptides, Collagène, Élastine',
                'Huile d\'amande douce, Beurre de karité, Vitamine E, Huile de pépins de raisin',
                'Gel d\'aloe vera, Huile de jojoba, Acide salicylique, Zinc PCA',
                'Eau thermale, Niacinamide, Acide azélaïque, Peptides, Ceramides',
                'Huile d\'argan, Beurre de karité, Vitamine C, Acide glycolique',
                'Eau purifiée, Glycérine, Panthénol, Acide lactique, Urée',
                'Huile de rose musquée, Beurre de cacao, Rétinol, Peptides'
            ];

            // Types de peau
            $skinTypesExamples = [
                ['normale'],
                ['seche'],
                ['grasse'],
                ['mixte'],
                ['sensible'],
                ['mature'],
                ['acneique'],
                ['tous'],
                ['normale', 'mixte'],
                ['seche', 'mature'],
                ['grasse', 'acneique'],
                ['sensible', 'normale'],
                ['tous']
            ];

            // Types de produits en vedette
            $featuredTypesExamples = [
                ['bestseller'],
                ['popular'],
                ['spotlight'],
                ['bestseller', 'popular'],
                ['popular', 'spotlight'],
                ['bestseller', 'spotlight'],
                ['bestseller', 'popular', 'spotlight'],
                [],
                ['bestseller'],
                ['popular'],
                ['spotlight'],
                ['bestseller', 'popular'],
                []
            ];

            // Mise à jour du produit avec des données aléatoires
            $product->update([
                'ingredients' => $ingredientsExamples[array_rand($ingredientsExamples)],
                'skin_types' => $skinTypesExamples[array_rand($skinTypesExamples)],
                'featured_types' => $featuredTypesExamples[array_rand($featuredTypesExamples)],
            ]);
        }

        $this->command->info('Données d\'ingrédients et types ajoutées aux produits avec succès !');
    }
}
