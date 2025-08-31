<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    public function index(Request $request)
    {
        $query = Courier::query();

        // Search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $couriers = $query->latest()->paginate(10);

        return view('admin.couriers.index', compact('couriers'));
    }

    public function create()
    {
        return view('admin.couriers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:couriers',
            'phone' => 'required|string|max:20',
            'vehicle_type' => 'required|string|max:100',
            'vehicle_number' => 'required|string|max:50',
            'status' => 'required|in:active,inactive,on_delivery',
            'availability' => 'boolean',
        ]);

        $data = $request->all();
        $data['availability'] = $request->has('availability');

        Courier::create($data);

        return redirect()->route('admin.couriers.index')->with('success', 'Coursier créé avec succès');
    }

    public function show(Courier $courier)
    {
        $courier->load('orders');
        return view('admin.couriers.show', compact('courier'));
    }

    public function edit(Courier $courier)
    {
        return view('admin.couriers.edit', compact('courier'));
    }

    public function update(Request $request, Courier $courier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:couriers,email,' . $courier->id,
            'phone' => 'required|string|max:20',
            'vehicle_type' => 'required|string|max:100',
            'vehicle_number' => 'required|string|max:50',
            'status' => 'required|in:active,inactive,on_delivery',
            'availability' => 'boolean',
        ]);

        $data = $request->all();
        $data['availability'] = $request->has('availability');

        $courier->update($data);

        return redirect()->route('admin.couriers.index')->with('success', 'Coursier mis à jour avec succès');
    }

    public function destroy(Courier $courier)
    {
        // Check if courier has active orders
        if ($courier->orders()->whereIn('status', ['pending', 'processing', 'shipped'])->count() > 0) {
            return redirect()->route('admin.couriers.index')->with('error', 'Impossible de supprimer un coursier avec des commandes actives');
        }

        $courier->delete();
        return redirect()->route('admin.couriers.index')->with('success', 'Coursier supprimé avec succès');
    }
}
