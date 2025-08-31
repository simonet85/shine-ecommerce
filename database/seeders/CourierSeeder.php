<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Seeder;

class CourierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $couriers = [
            [
                'name' => 'Mohammed Diallo',
                'email' => 'mohammed.diallo@courier.com',
                'phone' => '+225 0701234567',
                'vehicle_type' => 'Moto',
                'vehicle_number' => 'AB-123-CD',
                'status' => 'active',
                'availability' => true,
            ],
            [
                'name' => 'Fatou Traoré',
                'email' => 'fatou.traore@courier.com',
                'phone' => '+225 0702345678',
                'vehicle_type' => 'Voiture',
                'vehicle_number' => 'EF-456-GH',
                'status' => 'active',
                'availability' => true,
            ],
            [
                'name' => 'Kouassi Yao',
                'email' => 'kouassi.yao@courier.com',
                'phone' => '+225 0703456789',
                'vehicle_type' => 'Moto',
                'vehicle_number' => 'IJ-789-KL',
                'status' => 'active',
                'availability' => false,
            ],
            [
                'name' => 'Aminata Cissé',
                'email' => 'aminata.cisse@courier.com',
                'phone' => '+225 0704567890',
                'vehicle_type' => 'Voiture',
                'vehicle_number' => 'MN-012-OP',
                'status' => 'inactive',
                'availability' => false,
            ],
            [
                'name' => 'Bakary Koné',
                'email' => 'bakary.kone@courier.com',
                'phone' => '+225 0705678901',
                'vehicle_type' => 'Moto',
                'vehicle_number' => 'QR-345-ST',
                'status' => 'active',
                'availability' => true,
            ],
        ];

        foreach ($couriers as $courier) {
            Courier::create($courier);
        }
    }
}
