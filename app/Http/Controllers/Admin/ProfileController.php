<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('admin.profile.edit');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        // Si c'est un upload d'image de profil
        if ($request->hasFile('profile_image')) {
            $request->validate([
                'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // Delete old image if exists
            if ($user->profile_image && file_exists(storage_path('app/public/' . $user->profile_image))) {
                unlink(storage_path('app/public/' . $user->profile_image));
            }
            
            // Store new image
            $imagePath = $request->file('profile_image')->store('profile-images', 'public');
            $user->profile_image = $imagePath;
            $user->save();

            return redirect()->route('admin.profile.edit')->with('success', 'Photo de profil mise à jour avec succès');
        }

        // Si c'est une mise à jour des informations personnelles
        if ($request->filled('name') || $request->filled('email')) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            ]);

            $user->name = $request->name;
            $user->email = $request->email;
            $user->save();

            return redirect()->route('admin.profile.edit')->with('success', 'Informations personnelles mises à jour avec succès');
        }

        // Si c'est un changement de mot de passe
        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:8|confirmed',
            ]);

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect']);
            }

            $user->password = Hash::make($request->new_password);
            $user->save();

            return redirect()->route('admin.profile.edit')->with('success', 'Mot de passe mis à jour avec succès');
        }

        return redirect()->route('admin.profile.edit')->with('error', 'Aucune modification détectée');
    }

    public function updateImage(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Delete old image if exists
        if ($user->profile_image && file_exists(storage_path('app/public/' . $user->profile_image))) {
            unlink(storage_path('app/public/' . $user->profile_image));
        }
        
        // Store new image
        $imagePath = $request->file('profile_image')->store('profile-images', 'public');
        $user->profile_image = $imagePath;
        $user->save();

        return redirect()->route('admin.profile.edit')->with('success', 'Photo de profil mise à jour avec succès');
    }

    public function updateInfo(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('admin.profile.edit')->with('success', 'Informations personnelles mises à jour avec succès');
    }

    public function updatePassword(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('admin.profile.edit')->with('success', 'Mot de passe mis à jour avec succès');
    }
}
