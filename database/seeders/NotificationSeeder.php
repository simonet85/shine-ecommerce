<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $notifications = [
            [
                'title' => 'Promotion Spéciale -20%',
                'message' => 'Profitez de -20% sur tous les produits de soin du visage jusqu\'au 31 décembre !',
                'type' => 'success',
                'target_audience' => 'all',
                'scheduled_at' => now(),
                'active' => true,
                'sent_at' => now(),
            ],
            [
                'title' => 'Nouveaux Produits Arrivés',
                'message' => 'Découvrez notre nouvelle gamme de parfums naturels et bio !',
                'type' => 'info',
                'target_audience' => 'all',
                'scheduled_at' => now()->addDays(2),
                'active' => true,
                'sent_at' => null,
            ],
            [
                'title' => 'Maintenance Planifiée',
                'message' => 'Le site sera en maintenance le 15 janvier de 2h à 4h du matin.',
                'type' => 'warning',
                'target_audience' => 'all',
                'scheduled_at' => now()->addDays(5),
                'active' => true,
                'sent_at' => null,
            ],
            [
                'title' => 'Livraison Gratuite',
                'message' => 'Livraison gratuite pour toute commande supérieure à 50.000 FCFA !',
                'type' => 'success',
                'target_audience' => 'customers',
                'scheduled_at' => now()->addDays(1),
                'active' => true,
                'sent_at' => null,
            ],
            [
                'title' => 'Rappel de Stock',
                'message' => 'Le produit "Sérum Hydratant Visage" est en rupture de stock.',
                'type' => 'error',
                'target_audience' => 'admins',
                'scheduled_at' => now(),
                'active' => true,
                'sent_at' => now(),
            ],
            [
                'title' => 'Promotion Flash',
                'message' => 'Promotion flash : -30% sur les accessoires de maquillage !',
                'type' => 'success',
                'target_audience' => 'all',
                'scheduled_at' => now()->addHours(6),
                'active' => false,
                'sent_at' => null,
            ],
        ];

        foreach ($notifications as $notification) {
            Notification::create($notification);
        }
    }
}
