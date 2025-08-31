<?php

namespace App\Livewire\Shop;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryShow extends Component
{
    use WithPagination;

    public $category;
    public $search = '';
    public $selectedCategory = '';
    public $priceRange = 10000;
    public $skinType = '';

    public function mount($slug)
    {
        $this->category = Category::where('slug', $slug)->firstOrFail();
        $this->selectedCategory = $this->category->id;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatedPriceRange()
    {
        $this->resetPage();
    }

    public function updatedSkinType()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->selectedCategory = $this->category->id;
        $this->priceRange = 10000;
        $this->skinType = '';
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::query()
            ->where('category_id', $this->category->id)
            ->with('category');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->priceRange < 10000) {
            $query->where('price', '<=', $this->priceRange);
        }

        $products = $query->paginate(9);

        return view('livewire.shop.category-show', [
            'products' => $products,
            'categories' => Category::all()
        ]);
    }
}

