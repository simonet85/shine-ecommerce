<?php

namespace App\Livewire\Shop;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class ProductList extends Component
{
    use WithPagination;

    public $selectedCategory = '';
    public $search = '';
    public $priceRange = '';
    public $sortBy = '';
    public $inStockOnly = false;
    public $freeShippingOnly = false;
    public $isLoading = false;
    public $viewMode = 'grid'; // grid ou list
    public $perPage = 6; // 6, 12, 24, 48

    public function updatedSelectedCategory()
    {
        $this->setLoading();
        $this->resetPage();
    }

    public function updatedSearch()
    {
        // Debounce: ne pas déclencher immédiatement
        $this->dispatch('search-updated');
    }

    #[On('search-updated')]
    public function performSearch()
    {
        $this->setLoading();
        $this->resetPage();
    }

    public function updatedPriceRange()
    {
        $this->setLoading();
        $this->resetPage();
    }

    public function updatedSortBy()
    {
        $this->setLoading();
        $this->resetPage();
    }

    public function updatedInStockOnly()
    {
        $this->setLoading();
        $this->resetPage();
    }

    public function updatedFreeShippingOnly()
    {
        $this->setLoading();
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->setLoading();
        $this->resetPage();
    }

    public function toggleViewMode()
    {
        $this->viewMode = $this->viewMode === 'grid' ? 'list' : 'grid';
    }

    public function resetFilters()
    {
        $this->setLoading();
        $this->selectedCategory = '';
        $this->search = '';
        $this->priceRange = '';
        $this->sortBy = '';
        $this->inStockOnly = false;
        $this->freeShippingOnly = false;
        $this->resetPage();
    }

    public function nextPage()
    {
        $this->setLoading();
        $this->setPage($this->getPage() + 1);
    }

    public function previousPage()
    {
        $this->setLoading();
        $this->setPage($this->getPage() - 1);
    }

    public function gotoPage($page)
    {
        $this->setLoading();
        $this->setPage($page);
    }

    private function setLoading()
    {
        $this->isLoading = true;
        // Délai artificiel pour une meilleure UX (300ms)
        usleep(300000); // 300ms
        $this->isLoading = false;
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
        session()->flash('message', 'Produit ajouté au panier !');
        
        // Déclencher aussi l'événement JavaScript pour synchroniser avec le header
        $this->dispatch('cart-count-updated', count($cart));
    }

    public function toggleWishlist($productId)
    {
        $wishlist = session('wishlist', []);
        
        if (in_array($productId, $wishlist)) {
            // Remove from wishlist
            $wishlist = array_diff($wishlist, [$productId]);
            session()->flash('message', 'Produit retiré des favoris !');
        } else {
            // Add to wishlist
            $wishlist[] = $productId;
            session()->flash('message', 'Produit ajouté aux favoris !');
        }
        
        session(['wishlist' => $wishlist]);
        $this->dispatch('wishlist-updated');
        
        // Déclencher aussi l'événement JavaScript pour synchroniser avec le header
        $this->dispatch('wishlist-count-updated', count($wishlist));
    }

    public function render()
    {
        $query = Product::where('active', true)
            ->with('category');

        // Filtre par catégorie
        if ($this->selectedCategory && $this->selectedCategory !== '') {
            $query->where('category_id', $this->selectedCategory);
        }

        // Filtre par recherche
        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        // Filtre par fourchette de prix
        if ($this->priceRange) {
            switch ($this->priceRange) {
                case '0-20':
                    $query->where('price', '<=', 20000);
                    break;
                case '20-50':
                    $query->where('price', '>', 20000)->where('price', '<=', 50000);
                    break;
                case '50+':
                    $query->where('price', '>', 50000);
                    break;
            }
        }

        // Filtre par disponibilité (en stock)
        if ($this->inStockOnly) {
            $query->where('stock', '>', 0);
        }

        // Filtre par livraison gratuite (si le produit a cette option)
        if ($this->freeShippingOnly) {
            // Supposons qu'il y a un champ free_shipping dans la table products
            // Si ce champ n'existe pas, vous devrez l'ajouter ou adapter cette logique
            $query->where('free_shipping', true);
        }

        // Tri
        switch ($this->sortBy) {
            case 'price-asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price-desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                // Pertinence par défaut (plus récents en premier)
                $query->orderBy('created_at', 'desc');
                break;
        }

        $products = $query->paginate($this->perPage);
        $categories = Category::all();

        return view('livewire.shop.product-list', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}
