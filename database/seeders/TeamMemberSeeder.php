<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TeamMember;

class TeamMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teamMembers = [
            [
                'name' => 'Marie Dupont',
                'position' => 'Directrice Générale',
                'description' => 'Marie est passionnée par les produits naturels et bio. Elle a plus de 15 ans d\'expérience dans le secteur du bien-être et de la cosmétique naturelle.',
                'email' => 'marie.dupont@arvea-nature.com',
                'phone' => '+225 0701234567',
                'linkedin' => 'https://linkedin.com/in/marie-dupont',
                'twitter' => 'https://twitter.com/mariedupont',
                'instagram' => 'https://instagram.com/marie.dupont',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Jean Martin',
                'position' => 'Responsable Marketing',
                'description' => 'Jean est spécialisé dans le marketing digital et la communication. Il s\'assure que nos valeurs naturelles et éthiques sont bien transmises à nos clients.',
                'email' => 'jean.martin@arvea-nature.com',
                'phone' => '+225 0702345678',
                'linkedin' => 'https://linkedin.com/in/jean-martin',
                'twitter' => null,
                'instagram' => 'https://instagram.com/jean.martin',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Sophie Laurent',
                'position' => 'Experte Produits',
                'description' => 'Sophie est notre experte en formulation de produits naturels. Elle sélectionne avec soin chaque ingrédient pour garantir qualité et efficacité.',
                'email' => 'sophie.laurent@arvea-nature.com',
                'phone' => '+225 0703456789',
                'linkedin' => 'https://linkedin.com/in/sophie-laurent',
                'twitter' => 'https://twitter.com/sophielaurent',
                'instagram' => null,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'Pierre Dubois',
                'position' => 'Responsable Logistique',
                'description' => 'Pierre gère toute la chaîne logistique pour s\'assurer que nos produits arrivent en parfait état chez nos clients.',
                'email' => 'pierre.dubois@arvea-nature.com',
                'phone' => '+225 0704567890',
                'linkedin' => null,
                'twitter' => null,
                'instagram' => null,
                'is_active' => true,
                'order' => 4,
            ],
        ];

        foreach ($teamMembers as $member) {
            TeamMember::create($member);
        }
    }
}
