<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();

        $products = [
            // Soin du Visage
            [
                'name' => 'Sérum Hydratant Visage',
                'description' => 'Sérum hydratant intensif avec acide hyaluronique pour une peau repulpée et éclatante. Formule légère qui pénètre rapidement.',
                'price' => 45.99,
                'stock' => 25,
                'category_name' => 'Soin du Visage',
                'image_path' => 'images/products/Hydrating-Facial-Serum.jpg',
            ],
            [
                'name' => 'Crème Hydratante Corps',
                'description' => 'Crème hydratante riche pour le corps avec beurre de karité et huile d\'amande douce. Texture onctueuse qui nourrit intensément.',
                'price' => 32.99,
                'stock' => 40,
                'category_name' => 'Soin du Corps',
                'image_path' => 'images/products/Moisturizing-Body-Cream.jpg',
            ],
            [
                'name' => 'Rouge à Lèvres Naturel',
                'description' => 'Rouge à lèvres longue tenue avec des ingrédients naturels. Couleurs vibrantes et texture confortable.',
                'price' => 28.99,
                'stock' => 60,
                'category_name' => 'Maquillage',
                'image_path' => 'images/products/Natural-Lipstick.jpg',
            ],

            // Soin du Visage - Produits supplémentaires
            [
                'name' => 'Gel Nettoyant Doux',
                'description' => 'Gel nettoyant doux pour tous types de peau. Élimine les impuretés sans dessécher.',
                'price' => 24.99,
                'stock' => 35,
                'category_name' => 'Soin du Visage',
                'image_path' => 'images/products/Hydrating-Facial-Serum.jpg',
            ],
            [
                'name' => 'Masque Hydratant',
                'description' => 'Masque hydratant en tissu avec aloe vera et vitamine E. Utilisation 2-3 fois par semaine.',
                'price' => 18.99,
                'stock' => 20,
                'category_name' => 'Soin du Visage',
                'image_path' => 'images/products/Hydrating-Facial-Serum.jpg',
            ],

            // Soin du Corps - Produits supplémentaires
            [
                'name' => 'Huile de Massage Relaxante',
                'description' => 'Huile de massage avec lavande et camomille pour détendre les muscles et apaiser l\'esprit.',
                'price' => 38.99,
                'stock' => 15,
                'category_name' => 'Soin du Corps',
                'image_path' => 'images/products/Moisturizing-Body-Cream.jpg',
            ],
            [
                'name' => 'Gommage Corps Exfoliant',
                'description' => 'Gommage corps avec grains de sucre et huile de coco pour une peau douce et lisse.',
                'price' => 26.99,
                'stock' => 30,
                'category_name' => 'Soin du Corps',
                'image_path' => 'images/products/Moisturizing-Body-Cream.jpg',
            ],

            // Maquillage - Produits supplémentaires
            [
                'name' => 'Mascara Volume Intense',
                'description' => 'Mascara volumisant avec brosse en fibre pour des cils épais et recourbés.',
                'price' => 34.99,
                'stock' => 45,
                'category_name' => 'Maquillage',
                'image_path' => 'images/products/Natural-Lipstick.jpg',
            ],
            [
                'name' => 'Fond de Teint Teinté',
                'description' => 'Fond de teint teinté avec SPF 30, couverture légère et fini naturel.',
                'price' => 42.99,
                'stock' => 25,
                'category_name' => 'Maquillage',
                'image_path' => 'images/products/Natural-Lipstick.jpg',
            ],

            // Soin des Cheveux
            [
                'name' => 'Shampoing Hydratant',
                'description' => 'Shampoing hydratant avec kératine et huile d\'argan pour des cheveux doux et brillants.',
                'price' => 29.99,
                'stock' => 50,
                'category_name' => 'Soin des Cheveux',
                'image_path' => 'images/products/Hydrating-Facial-Serum.jpg',
            ],
            [
                'name' => 'Masque Capillaire Réparateur',
                'description' => 'Masque capillaire intensif pour réparer les cheveux abîmés et restaurer leur vitalité.',
                'price' => 36.99,
                'stock' => 20,
                'category_name' => 'Soin des Cheveux',
                'image_path' => 'images/products/Moisturizing-Body-Cream.jpg',
            ],

            // Parfums
            [
                'name' => 'Eau de Parfum Florale',
                'description' => 'Eau de parfum avec des notes de rose, jasmin et vanille. Sillage délicat et tenue longue.',
                'price' => 89.99,
                'stock' => 15,
                'category_name' => 'Parfums',
                'image_path' => 'images/products/Natural-Lipstick.jpg',
            ],
            [
                'name' => 'Parfum d\'Intérieur Naturel',
                'description' => 'Parfum d\'intérieur avec des huiles essentielles naturelles pour purifier l\'air.',
                'price' => 48.99,
                'stock' => 25,
                'category_name' => 'Parfums',
                'image_path' => 'images/products/Hydrating-Facial-Serum.jpg',
            ],
        ];

        foreach ($products as $product) {
            $category = $categories->where('name', $product['category_name'])->first();
            
            Product::create([
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'description' => $product['description'],
                'price' => $product['price'],
                'stock' => $product['stock'],
                'category_id' => $category ? $category->id : null,
                'image_path' => $product['image_path'],
                'active' => true,
            ]);
        }
    }
}
