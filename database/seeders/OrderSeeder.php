<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Courier;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $products = Product::all();
        $couriers = Courier::where('status', 'active')->get();

        if ($users->isEmpty() || $products->isEmpty()) {
            return;
        }

        $orders = [
            [
                'user_id' => $users->first()->id,
                'order_number' => 'ORD-' . date('Y') . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT),
                'status' => 'delivered',
                'total_amount' => 78980,
                'shipping_address' => '123 Rue de la Paix, Abidjan, Côte d\'Ivoire',
                'billing_address' => '123 Rue de la Paix, Abidjan, Côte d\'Ivoire',
                'payment_method' => 'card',
                'payment_status' => 'paid',
                'courier_id' => $couriers->first()?->id,
                'notes' => 'Livraison en matinée préférée',
            ],
            [
                'user_id' => $users->first()->id,
                'order_number' => 'ORD-' . date('Y') . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT),
                'status' => 'processing',
                'total_amount' => 45650,
                'shipping_address' => '456 Avenue des Cocotiers, Yamoussoukro, Côte d\'Ivoire',
                'billing_address' => '456 Avenue des Cocotiers, Yamoussoukro, Côte d\'Ivoire',
                'payment_method' => 'mobile_money',
                'payment_status' => 'paid',
                'courier_id' => $couriers->first()?->id,
                'notes' => 'Fragile - Manipuler avec précaution',
            ],
            [
                'user_id' => $users->first()->id,
                'order_number' => 'ORD-' . date('Y') . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT),
                'status' => 'pending',
                'total_amount' => 123450,
                'shipping_address' => '789 Boulevard du Commerce, Bouaké, Côte d\'Ivoire',
                'billing_address' => '789 Boulevard du Commerce, Bouaké, Côte d\'Ivoire',
                'payment_method' => 'card',
                'payment_status' => 'pending',
                'courier_id' => null,
                'notes' => null,
            ],
            [
                'user_id' => $users->first()->id,
                'order_number' => 'ORD-' . date('Y') . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT),
                'status' => 'shipped',
                'total_amount' => 67890,
                'shipping_address' => '321 Rue des Artisans, San-Pédro, Côte d\'Ivoire',
                'billing_address' => '321 Rue des Artisans, San-Pédro, Côte d\'Ivoire',
                'payment_method' => 'mobile_money',
                'payment_status' => 'paid',
                'courier_id' => $couriers->first()?->id,
                'notes' => 'Livraison entre 14h et 18h',
            ],
            [
                'user_id' => $users->first()->id,
                'order_number' => 'ORD-' . date('Y') . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT),
                'status' => 'cancelled',
                'total_amount' => 34560,
                'shipping_address' => '654 Avenue de l\'Indépendance, Korhogo, Côte d\'Ivoire',
                'billing_address' => '654 Avenue de l\'Indépendance, Korhogo, Côte d\'Ivoire',
                'payment_method' => 'card',
                'payment_status' => 'failed',
                'courier_id' => null,
                'notes' => 'Commande annulée par le client',
            ],
        ];

        foreach ($orders as $orderData) {
            $order = Order::create($orderData);

            // Créer des éléments de commande aléatoires
            $randomProducts = $products->random(rand(1, 3));
            foreach ($randomProducts as $product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => rand(1, 3),
                    'price' => $product->price,
                    'total' => $product->price * rand(1, 3),
                ]);
            }
        }
    }
}
