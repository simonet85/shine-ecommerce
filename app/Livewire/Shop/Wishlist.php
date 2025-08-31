<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class Wishlist extends Component
{
    use WithPagination;

    public function getWishlistProductsProperty()
    {
        $wishlist = session('wishlist', []);
        
        if (empty($wishlist)) {
            return collect([]);
        }
        
        return Product::whereIn('id', $wishlist)->get();
    }

    public function removeFromWishlist($productId)
    {
        $wishlist = session('wishlist', []);
        
        if (in_array($productId, $wishlist)) {
            $wishlist = array_diff($wishlist, [$productId]);
            session(['wishlist' => $wishlist]);
            
            $this->dispatch('wishlist-updated');
        }
    }

    public function addToCart($productId)
    {
        $product = \App\Models\Product::find($productId);
        if (!$product) return;
        
        $cart = session('cart', []);
        
        if (isset($cart[$productId])) {
            // Si c'est un tableau (nouveau format), on incrémente la quantité
            if (is_array($cart[$productId])) {
                $cart[$productId]['quantity'] += 1;
            } else {
                // Si c'est un scalaire (ancien format), on convertit
                $currentQuantity = $cart[$productId];
                $cart[$productId] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $currentQuantity + 1,
                    'image' => $product->image_path,
                ];
            }
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image_path,
            ];
        }
        
        session(['cart' => $cart]);
        
        $this->dispatch('cart-updated');
    }

    public function clearWishlist()
    {
        session()->forget('wishlist');
        $this->dispatch('wishlist-updated');
    }

    public function render()
    {
        return view('livewire.shop.wishlist');
    }
}
