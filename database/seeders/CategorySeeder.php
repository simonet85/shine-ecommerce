<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Soin du Visage',
                'description' => 'Produits de soin pour le visage : nettoyants, hydratants, sérums et masques.',
                'slug' => 'soin-du-visage',
            ],
            [
                'name' => 'Soin du Corps',
                'description' => 'Produits de soin pour le corps : lotions, crèmes, gommages et huiles.',
                'slug' => 'soin-du-corps',
            ],
            [
                'name' => 'Soin des Cheveux',
                'description' => 'Produits de soin pour les cheveux : shampoings, après-shampoings, masques et huiles.',
                'slug' => 'soin-des-cheveux',
            ],
            [
                'name' => 'Parfums',
                'description' => 'Parfums et eaux de toilette pour hommes et femmes.',
                'slug' => 'parfums',
            ],
            [
                'name' => 'Maquillage',
                'description' => 'Produits de maquillage : fonds de teint, rouges à lèvres, mascaras et palettes.',
                'slug' => 'maquillage',
            ],
            [
                'name' => 'Accessoires',
                'description' => 'Accessoires de beauté : pinceaux, éponges, miroirs et étuis.',
                'slug' => 'accessoires',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
