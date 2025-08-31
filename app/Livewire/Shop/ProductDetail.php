<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use Livewire\Component;

class ProductDetail extends Component
{
    public $product;
    public $quantity = 1;
    public $similarProducts;

    public function mount($slug = null)
    {
        if ($slug) {
            $this->product = Product::where('slug', $slug)->with(['category', 'ingredientRelations'])->firstOrFail();
            $this->loadSimilarProducts();
        }
    }

    public function loadSimilarProducts()
    {
        // D'abord, essayer de trouver des produits de la même catégorie
        $this->similarProducts = Product::where('category_id', $this->product->category_id)
            ->where('id', '!=', $this->product->id)
            ->where('active', true)
            ->limit(3)
            ->get();

        // Si on n'a pas assez de produits de la même catégorie, compléter avec d'autres produits
        if ($this->similarProducts->count() < 3) {
            $remainingCount = 3 - $this->similarProducts->count();
            $additionalProducts = Product::where('id', '!=', $this->product->id)
                ->where('category_id', '!=', $this->product->category_id)
                ->where('active', true)
                ->limit($remainingCount)
                ->get();

            $this->similarProducts = $this->similarProducts->merge($additionalProducts);
        }
    }

    public function addToCart()
    {
        $cart = session()->get('cart', []);
        
        // Gérer les deux formats de panier (legacy et nouveau)
        if (isset($cart[$this->product->id])) {
            // Si c'est un tableau (nouveau format), on incrémente la quantité
            if (is_array($cart[$this->product->id])) {
                $cart[$this->product->id]['quantity'] += $this->quantity;
            } else {
                // Si c'est un scalaire (ancien format), on convertit
                $currentQuantity = $cart[$this->product->id];
                $cart[$this->product->id] = [
                    'id' => $this->product->id,
                    'name' => $this->product->name,
                    'price' => $this->product->price,
                    'quantity' => $currentQuantity + $this->quantity,
                    'image' => $this->product->image_path,
                ];
            }
        } else {
            $cart[$this->product->id] = [
                'id' => $this->product->id,
                'name' => $this->product->name,
                'price' => $this->product->price,
                'quantity' => $this->quantity,
                'image' => $this->product->image_path,
            ];
        }
        
        session()->put('cart', $cart);
        
        // Déclencher les événements pour mettre à jour les compteurs
        $this->dispatch('cart-updated');
        $this->dispatch('cart-count-updated', count($cart));
        
        session()->flash('message', 'Produit ajouté au panier !');
    }

    public function addToWishlist()
    {
        $wishlist = session()->get('wishlist', []);
        
        if (!in_array($this->product->id, $wishlist)) {
            $wishlist[] = $this->product->id;
            session()->put('wishlist', $wishlist);
            
            // Déclencher les événements pour mettre à jour les compteurs
            $this->dispatch('wishlist-updated');
            $this->dispatch('wishlist-count-updated', count($wishlist));
            
            session()->flash('message', 'Produit ajouté à la liste de souhaits !');
        } else {
            // Retirer de la wishlist si déjà présent
            $wishlist = array_diff($wishlist, [$this->product->id]);
            session()->put('wishlist', $wishlist);
            
            // Déclencher les événements pour mettre à jour les compteurs
            $this->dispatch('wishlist-updated');
            $this->dispatch('wishlist-count-updated', count($wishlist));
            
            session()->flash('message', 'Produit retiré de la liste de souhaits !');
        }
    }

    public function incrementQuantity()
    {
        $this->quantity++;
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function getIsInWishlistProperty()
    {
        $wishlist = session()->get('wishlist', []);
        return in_array($this->product->id, $wishlist);
    }

    public function render()
    {
        return view('livewire.shop.product-detail');
    }
}
