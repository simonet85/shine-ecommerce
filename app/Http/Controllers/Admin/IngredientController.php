<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\Request;

class IngredientController extends Controller
{
    public function index(Request $request)
    {
        $query = Ingredient::query();

        // Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('active', $request->status === 'active');
        }

        $ingredients = $query->latest()->paginate(10);

        return view('admin.ingredients.index', compact('ingredients'));
    }

    public function create()
    {
        return view('admin.ingredients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ingredients',
            'description' => 'required|string',
            'benefits' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',
            'active' => 'boolean',
        ]);

        Ingredient::create([
            'name' => $request->name,
            'description' => $request->description,
            'benefits' => $request->benefits,
            'icon' => $request->icon ?: 'fas fa-leaf',
            'active' => $request->has('active'),
        ]);

        return redirect()->route('admin.ingredients.index')->with('success', '✅ Ingrédient créé avec succès !');
    }

    public function show(Ingredient $ingredient)
    {
        $ingredient->load('products');
        return view('admin.ingredients.show', compact('ingredient'));
    }

    public function edit(Ingredient $ingredient)
    {
        return view('admin.ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ingredients,name,' . $ingredient->id,
            'description' => 'required|string',
            'benefits' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',
            'active' => 'boolean',
        ]);

        $ingredient->update([
            'name' => $request->name,
            'description' => $request->description,
            'benefits' => $request->benefits,
            'icon' => $request->icon ?: 'fas fa-leaf',
            'active' => $request->has('active'),
        ]);

        return redirect()->route('admin.ingredients.index')->with('success', '✅ Ingrédient mis à jour avec succès !');
    }

    public function destroy(Ingredient $ingredient)
    {
        $ingredient->delete();
        return redirect()->route('admin.ingredients.index')->with('success', '🗑️ Ingrédient supprimé avec succès !');
    }
}
