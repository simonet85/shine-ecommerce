<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use Livewire\Component;

class Cart extends Component
{
    public array $cart = []; // [productId => qty]

    public function mount()
    {
        $this->cart = session('cart', []);
        
        // Migrer l'ancien format vers le nouveau si nécessaire
        $this->migrateCartFormat();
        
        // Nettoyer le panier des données invalides
        $this->cleanCart();
    }
    
    private function migrateCartFormat()
    {
        $needsMigration = false;
        $migratedCart = [];
        
        foreach ($this->cart as $productId => $data) {
            if (is_array($data)) {
                // Nouveau format déjà en place
                $migratedCart[$productId] = $data;
            } else {
                // Ancien format, on migre
                $product = Product::find($productId);
                if ($product) {
                    $migratedCart[$productId] = [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'quantity' => (int)$data,
                        'image' => $product->image_path,
                    ];
                    $needsMigration = true;
                }
            }
        }
        
        if ($needsMigration) {
            $this->cart = $migratedCart;
            $this->persist();
        }
    }

    public function add(int $productId)
    {
        $product = Product::find($productId);
        if (!$product) return;
        
        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity'] += 1;
        } else {
            $this->cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image_path,
            ];
        }
        $this->persist();
    }

    public function remove(int $productId)
    {
        unset($this->cart[$productId]);
        $this->persist();
    }

    public function clearCart()
    {
        $this->cart = [];
        $this->persist();
    }

    public function updateQuantity(int $productId, int $quantity)
    {
        $quantity = (int) $quantity;
        
        if ($quantity <= 0) {
            unset($this->cart[$productId]);
        } else {
            if (isset($this->cart[$productId]) && is_array($this->cart[$productId])) {
                $this->cart[$productId]['quantity'] = $quantity;
            }
        }
        $this->persist();
    }

    private function persist()
    {
        session(['cart' => $this->cart]);
        $this->dispatch('cart-updated');
    }

    private function cleanCart()
    {
        // Nettoyer le panier des données invalides
        $cleanedCart = [];
        
        foreach ($this->cart as $productId => $data) {
            // S'assurer que productId est un entier
            $productId = (int) $productId;
            
            if (is_array($data) && isset($data['quantity']) && $data['quantity'] > 0 && Product::find($productId)) {
                $cleanedCart[$productId] = $data;
            }
        }
        
        $this->cart = $cleanedCart;
        $this->persist();
    }

    public function getLinesProperty()
    {
        try {
            if (!is_array($this->cart)) {
                $this->cart = [];
                $this->persist();
                return collect([]);
            }

            return collect($this->cart)->map(function ($data, $pid) {
                // Vérifier que les données sont valides
                if (!is_array($data) || !isset($data['quantity']) || !is_numeric($pid)) {
                    return null;
                }

                $p = Product::find((int) $pid);
                if (!$p) {
                    unset($this->cart[$pid]);
                    $this->persist();
                    return null;
                }
                
                // S'assurer que qty est un nombre entier positif
                $qty = max(1, (int) $data['quantity']);
                
                // S'assurer que le prix est un nombre positif
                $price = max(0, (float) $p->price);
                
                $line = ['p' => $p, 'qty' => $qty, 'total' => $qty * $price];
                return $line;
            })->filter();
        } catch (\Exception $e) {
            // En cas d'erreur, nettoyer le panier et retourner une collection vide
            $this->cart = [];
            $this->persist();
            return collect([]);
        }
    }

    public function getTotalProperty()
    {
        try {
            return $this->lines->sum(function($line) {
                return $line['total'] ?? 0;
            });
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function render()
    {
        try {
            // Récupérer les produits suggérés
            $suggestedProducts = Product::where('active', true)->take(4)->get();
            
            return view('livewire.shop.cart', [
                'suggestedProducts' => $suggestedProducts
            ]);
        } catch (\Exception $e) {
            // En cas d'erreur, retourner une vue d'erreur simple
            return view('livewire.shop.cart-error', ['error' => $e->getMessage()]);
        }
    }
}
