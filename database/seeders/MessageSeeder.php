<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
            [
                'name' => 'Aïcha Koné',
                'email' => 'aicha.kone@example.com',
                'phone' => '+225 0701234567',
                'subject' => 'Question sur les produits',
                'message' => 'Bonjour, j\'aimerais savoir si vous avez des produits adaptés aux peaux sensibles. Merci pour votre réponse.',
                'read' => false,
            ],
            [
                'name' => 'Moussa Traoré',
                'email' => 'moussa.traore@example.com',
                'phone' => '+225 0702345678',
                'subject' => 'Problème de livraison',
                'message' => 'Bonjour, ma commande n\'est toujours pas arrivée après 5 jours. Pouvez-vous vérifier le statut ?',
                'read' => true,
            ],
            [
                'name' => 'Fatou Diabaté',
                'email' => 'fatou.diabate@example.com',
                'phone' => '+225 0703456789',
                'subject' => 'Demande de remboursement',
                'message' => 'J\'ai reçu un produit défectueux et j\'aimerais demander un remboursement. Comment procéder ?',
                'read' => false,
            ],
            [
                'name' => 'Kouassi Yao',
                'email' => 'kouassi.yao@example.com',
                'phone' => '+225 0704567890',
                'subject' => 'Suggestion d\'amélioration',
                'message' => 'Votre site est très bien, mais il serait pratique d\'avoir un système de suivi en temps réel des commandes.',
                'read' => true,
            ],
            [
                'name' => 'Aminata Cissé',
                'email' => 'aminata.cisse@example.com',
                'phone' => '+225 0705678901',
                'subject' => 'Partenariat commercial',
                'message' => 'Bonjour, je représente une boutique de cosmétiques et j\'aimerais discuter d\'un partenariat possible.',
                'read' => false,
            ],
            [
                'name' => 'Bakary Diallo',
                'email' => 'bakary.diallo@example.com',
                'phone' => '+225 0706789012',
                'subject' => 'Question technique',
                'message' => 'Je n\'arrive pas à créer mon compte sur votre site. Pouvez-vous m\'aider ?',
                'read' => true,
            ],
            [
                'name' => 'Mariama Ouattara',
                'email' => 'mariama.ouattara@example.com',
                'phone' => '+225 0707890123',
                'subject' => 'Commande en retard',
                'message' => 'Ma commande était prévue pour hier mais n\'est toujours pas arrivée. Pouvez-vous me tenir informé ?',
                'read' => false,
            ],
            [
                'name' => 'Sékou Touré',
                'email' => 'sekou.toure@example.com',
                'phone' => '+225 0708901234',
                'subject' => 'Demande d\'informations',
                'message' => 'Bonjour, j\'aimerais connaître vos conditions de livraison pour les commandes en province.',
                'read' => true,
            ],
        ];

        foreach ($messages as $message) {
            Message::create($message);
        }
    }
}
