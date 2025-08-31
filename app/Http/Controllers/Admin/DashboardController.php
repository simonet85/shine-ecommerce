<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\Message;
use App\Models\Notification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->hasRole('admin')) {
            // Statistiques complètes pour les administrateurs
            $stats = [
                'total_products' => Product::count(),
                'total_categories' => Category::count(),
                'total_orders' => Order::count(),
                'unread_messages' => Message::where('read', false)->count(),
                'featured_products' => Product::where('featured', true)->count(),
                'active_products' => Product::where('active', true)->count(),
            ];

            $recent_orders = Order::with('user')->latest()->take(5)->get();
            $recent_messages = Message::latest()->take(5)->get();
        } else {
            // Statistiques pour les clients (leurs propres données)
            $stats = [
                'total_products' => Product::where('active', true)->count(),
                'total_categories' => Category::count(),
                'total_orders' => Order::where('user_id', $user->id)->count(),
                'unread_messages' => Message::where('user_id', $user->id)->where('read', false)->count(),
                'featured_products' => Product::where('featured', true)->where('active', true)->count(),
                'active_products' => Product::where('active', true)->count(),
            ];

            $recent_orders = Order::where('user_id', $user->id)->with('user')->latest()->take(5)->get();
            $recent_messages = Message::where('user_id', $user->id)->latest()->take(5)->get();
        }

        // Notifications pertinentes pour l'utilisateur
        $recent_notifications = Notification::where('active', true)
            ->where(function($query) use ($user) {
                $query->where('target_audience', 'all');
                
                if ($user->hasRole('admin')) {
                    $query->orWhere('target_audience', 'admins');
                }
                
                if ($user->hasRole('customer')) {
                    $query->orWhere('target_audience', 'customers');
                }
            })
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'recent_messages', 'recent_notifications'));
    }
}
