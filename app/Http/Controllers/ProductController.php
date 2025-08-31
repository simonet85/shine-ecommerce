<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($slug)
    {
        $product = Product::where('slug', $slug)->with('category')->firstOrFail();
        return view('shop.product-detail', compact('product'));
    }

    public function addToCart(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);
        
        $cart = session('cart', []);
        $cart[$productId] = ($cart[$productId] ?? 0) + $quantity;
        session(['cart' => $cart]);
        
        return response()->json([
            'success' => true,
            'message' => 'Produit ajouté au panier !',
            'cart_count' => count($cart)
        ]);
    }

    public function addToWishlist(Request $request)
    {
        $productId = $request->input('product_id');
        $wishlist = session('wishlist', []);
        
        if (in_array($productId, $wishlist)) {
            $wishlist = array_diff($wishlist, [$productId]);
            $message = 'Produit retiré des favoris !';
        } else {
            $wishlist[] = $productId;
            $message = 'Produit ajouté aux favoris !';
        }
        
        session(['wishlist' => $wishlist]);
        
        return response()->json([
            'success' => true,
            'message' => $message,
            'wishlist_count' => count($wishlist)
        ]);
    }

    public function getCartCount()
    {
        $cart = session('cart', []);
        return response()->json([
            'count' => count($cart)
        ]);
    }

    public function getWishlistCount()
    {
        $wishlist = session('wishlist', []);
        return response()->json([
            'count' => count($wishlist)
        ]);
    }
}

