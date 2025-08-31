<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions for Admin
        $adminPermissions = [
            // Dashboard
            'view-dashboard',
            
            // Products
            'view-products',
            'create-products',
            'edit-products',
            'delete-products',
            'toggle-featured-products',
            
            // Categories
            'view-categories',
            'create-categories',
            'edit-categories',
            'delete-categories',
            
            // Orders
            'view-orders',
            'create-orders',
            'edit-orders',
            'delete-orders',
            'assign-courier',
            
            // Users
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            
            // Couriers
            'view-couriers',
            'create-couriers',
            'edit-couriers',
            'delete-couriers',
            
            // Ingredients
            'view-ingredients',
            'create-ingredients',
            'edit-ingredients',
            'delete-ingredients',
            
            // Messages
            'view-messages',
            'create-messages',
            'edit-messages',
            'delete-messages',
            'mark-messages-read',
            
            // Notifications
            'view-notifications',
            'create-notifications',
            'edit-notifications',
            'delete-notifications',
            
            // Profile
            'edit-profile',
        ];

        // Create permissions for Customer
        $customerPermissions = [
            'view-products',
            'view-categories',
            'place-orders',
            'view-own-orders',
            'edit-own-profile',
            'add-to-cart',
            'add-to-wishlist',
            'contact-support',
        ];

        // Create all permissions
        $allPermissions = array_merge($adminPermissions, $customerPermissions);
        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // Assign permissions to admin role
        $adminRole->givePermissionTo($adminPermissions);

        // Assign permissions to customer role
        $customerRole->givePermissionTo($customerPermissions);

        // Assign admin role to existing users (you can modify this as needed)
        $users = User::all();
        foreach ($users as $user) {
            // Assign admin role to the first user, customer role to others
            if ($user->id === 1) {
                $user->assignRole('admin');
            } else {
                $user->assignRole('customer');
            }
        }

        $this->command->info('Roles and permissions created successfully!');
        $this->command->info('Admin role assigned to user ID 1');
        $this->command->info('Customer role assigned to other users');
    }
}
