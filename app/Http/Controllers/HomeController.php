<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $wishlist = $request->get('wishlist');
        
        // Récupérer les catégories (limitées à 4)
        $categories = Category::take(4)->get();
        
        // Récupérer les produits populaires
        $products = Product::where('active', true)->take(4)->get();
        
        // Si une recherche est effectuée, rediriger vers la page des produits
        if ($search) {
            return redirect()->route('shop.index', ['search' => $search]);
        }
        
        // Si on veut voir les favoris, rediriger vers la page des produits
        if ($wishlist) {
            return redirect()->route('shop.index', ['wishlist' => 1]);
        }
        
        return view('shop.index', compact('categories', 'products'));
    }
}
