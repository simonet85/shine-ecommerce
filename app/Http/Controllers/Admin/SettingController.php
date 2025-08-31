<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /**
     * Afficher la page des paramètres du site
     */
    public function index()
    {
        $settings = Setting::orderBy('sort_order')->get()->groupBy('group');
        $groups = Setting::GROUPS;
        
        return view('admin.settings.index', compact('settings', 'groups'));
    }

    /**
     * Mettre à jour plusieurs paramètres en une fois
     */
    public function updateMultiple(Request $request)
    {
        $section = $request->input('section', 'all');
        $settings = $request->except('_token', '_method', 'section');
        
        $updatedCount = 0;
        $errors = [];

        // Récupérer tous les paramètres du groupe pour gérer les checkboxes non cochées
        $allSettings = Setting::where('group', $section)->get();
        
        foreach ($allSettings as $setting) {
            try {
                // Pour les paramètres de type boolean, vérifier s'ils sont présents dans la requête
                if ($setting->type === 'boolean') {
                    $value = $request->has($setting->key) ? '1' : '0';
                } else {
                    // Pour les autres types, prendre la valeur de la requête
                    $value = $request->input($setting->key, $setting->value);
                }

                // Validation selon le type
                $this->validateSetting($setting, $value);

                // Gestion des uploads d'images
                if ($setting->type === 'image' && $request->hasFile($setting->key)) {
                    $value = $this->handleImageUpload($request->file($setting->key), $setting);
                }

                $setting->update(['value' => $value]);
                $updatedCount++;

            } catch (\Exception $e) {
                $errors[] = "Erreur pour {$setting->key}: " . $e->getMessage();
            }
        }

        // Nettoyer le cache des paramètres
        Cache::forget('site_settings');

        if (!empty($errors)) {
            return redirect()->back()
                ->withErrors($errors)
                ->withInput();
        }

        $message = $this->getSuccessMessage($section, $updatedCount);
        
        return redirect()->back()->with('success', $message);
    }

    /**
     * Mettre à jour un paramètre individuel
     */
    public function update(Request $request, Setting $setting)
    {
        // Pour les paramètres de type boolean, gérer le cas spécial
        if ($setting->type === 'boolean') {
            $value = $request->has('value') ? '1' : '0';
        } else {
            $request->validate([
                'value' => $this->getValidationRules($setting->type),
            ]);
            $value = $request->input('value');

            // Gestion des uploads d'images
            if ($setting->type === 'image' && $request->hasFile('value')) {
                $value = $this->handleImageUpload($request->file('value'), $setting);
            }
        }

        $setting->update(['value' => $value]);

        // Nettoyer le cache
        Cache::forget('site_settings');

        return redirect()->back()
            ->with('success', "Le paramètre '{$setting->label}' a été mis à jour avec succès.");
    }

    /**
     * Afficher les paramètres par groupe
     */
    public function showGroup(string $group)
    {
        $settings = Setting::where('group', $group)
            ->orderBy('sort_order')
            ->get();

        $groupName = Setting::GROUPS[$group] ?? $group;

        return view('admin.settings.group', compact('settings', 'groupName', 'group'));
    }

    /**
     * Réinitialiser les paramètres par défaut
     */
    public function resetDefaults()
    {
        // Supprimer tous les paramètres existants
        Setting::truncate();

        // Recréer les paramètres par défaut
        $this->createDefaultSettings();

        Cache::forget('site_settings');

        return redirect()->back()
            ->with('success', 'Tous les paramètres ont été réinitialisés aux valeurs par défaut.');
    }

    /**
     * Exporter les paramètres
     */
    public function export()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        return response()->json($settings)
            ->header('Content-Disposition', 'attachment; filename="settings.json"');
    }

    /**
     * Importer les paramètres
     */
    public function import(Request $request)
    {
        $request->validate([
            'settings_file' => 'required|file|mimes:json'
        ]);

        $content = file_get_contents($request->file('settings_file')->getPathname());
        $importedSettings = json_decode($content, true);

        if (!$importedSettings) {
            return redirect()->back()
                ->withErrors(['settings_file' => 'Le fichier JSON est invalide.']);
        }

        $updatedCount = 0;

        foreach ($importedSettings as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if ($setting) {
                $setting->update(['value' => $value]);
                $updatedCount++;
            }
        }

        Cache::forget('site_settings');

        return redirect()->back()
            ->with('success', "{$updatedCount} paramètres ont été importés avec succès.");
    }

    /**
     * Gérer l'upload d'image
     */
    private function handleImageUpload($file, Setting $setting): string
    {
        // Supprimer l'ancienne image si elle existe
        if ($setting->value && Storage::disk('public')->exists($setting->value)) {
            Storage::disk('public')->delete($setting->value);
        }

        // Stocker la nouvelle image
        $path = $file->store('settings', 'public');
        
        return $path;
    }

    /**
     * Valider un paramètre selon son type
     */
    private function validateSetting(Setting $setting, $value): void
    {
        $rules = $this->getValidationRules($setting->type);
        
        $validator = validator(['value' => $value], ['value' => $rules]);
        
        if ($validator->fails()) {
            throw new \Exception($validator->errors()->first('value'));
        }
    }

    /**
     * Obtenir les règles de validation selon le type
     */
    private function getValidationRules(string $type): string
    {
        return match($type) {
            'email' => 'nullable|email',
            'url' => 'nullable|url',
            'number' => 'nullable|numeric',
            'boolean' => 'nullable|in:0,1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'textarea' => 'nullable|string|max:1000',
            default => 'nullable|string|max:255'
        };
    }

    /**
     * Obtenir le message de succès
     */
    private function getSuccessMessage(string $section, int $count): string
    {
        $sectionNames = [
            'identity' => 'Identité du site',
            'contact' => 'Informations de contact',
            'social' => 'Réseaux sociaux',
            'footer' => 'Pied de page',
            'seo' => 'Paramètres SEO',
            'business' => 'Informations commerciales',
            'technical' => 'Paramètres techniques',
            'pages' => 'Paramètres des pages',
            'all' => 'Tous les paramètres'
        ];

        $sectionName = $sectionNames[$section] ?? 'Paramètres';
        
        if ($count === 0) {
            return "Aucun paramètre n'a été modifié.";
        }

        return "{$sectionName} mis à jour avec succès ({$count} paramètre" . ($count > 1 ? 's' : '') . ").";
    }

    /**
     * Créer les paramètres par défaut
     */
    private function createDefaultSettings(): void
    {
        $defaultSettings = [
            // Identité du site
            ['key' => 'site_logo', 'value' => null, 'type' => 'image', 'group' => 'identity', 'label' => 'Logo du site', 'description' => 'Logo principal de votre site', 'sort_order' => 1],
            ['key' => 'site_title', 'value' => 'Arvéa Nature', 'type' => 'text', 'group' => 'identity', 'label' => 'Titre du site', 'description' => 'Nom de votre entreprise', 'sort_order' => 2],
            ['key' => 'site_subtitle', 'value' => 'Votre boutique nature et bien-être', 'type' => 'text', 'group' => 'identity', 'label' => 'Sous-titre', 'description' => 'Description courte de votre site', 'sort_order' => 3],
            
            // Contact
            ['key' => 'contact_email', 'value' => 'contact@arvea-nature.com', 'type' => 'email', 'group' => 'contact', 'label' => 'Email de contact', 'description' => 'Adresse email principale', 'sort_order' => 1],
            ['key' => 'contact_phone', 'value' => '+225 0123456789', 'type' => 'phone', 'group' => 'contact', 'label' => 'Téléphone', 'description' => 'Numéro de téléphone principal', 'sort_order' => 2],
            ['key' => 'contact_address', 'value' => 'Abidjan, Côte d\'Ivoire', 'type' => 'textarea', 'group' => 'contact', 'label' => 'Adresse', 'description' => 'Adresse complète de votre entreprise', 'sort_order' => 3],
            
            // Réseaux sociaux
            ['key' => 'social_facebook', 'value' => null, 'type' => 'url', 'group' => 'social', 'label' => 'Facebook', 'description' => 'Lien vers votre page Facebook', 'sort_order' => 1],
            ['key' => 'social_instagram', 'value' => null, 'type' => 'url', 'group' => 'social', 'label' => 'Instagram', 'description' => 'Lien vers votre compte Instagram', 'sort_order' => 2],
            ['key' => 'social_youtube', 'value' => null, 'type' => 'url', 'group' => 'social', 'label' => 'YouTube', 'description' => 'Lien vers votre chaîne YouTube', 'sort_order' => 3],
            
            // Footer
            ['key' => 'footer_title', 'value' => 'Arvéa', 'type' => 'text', 'group' => 'footer', 'label' => 'Titre du footer', 'description' => 'Titre affiché dans le pied de page', 'sort_order' => 1],
            ['key' => 'footer_description', 'value' => 'Votre partenaire nature et bien-être', 'type' => 'textarea', 'group' => 'footer', 'label' => 'Description du footer', 'description' => 'Description dans le pied de page', 'sort_order' => 2],
            ['key' => 'copyright_text', 'value' => '© 2024 Arvéa Nature. Tous droits réservés.', 'type' => 'text', 'group' => 'footer', 'label' => 'Copyright', 'description' => 'Texte de copyright', 'sort_order' => 3],
            
            // SEO
            ['key' => 'meta_description', 'value' => 'Découvrez nos produits naturels et bio pour votre bien-être quotidien', 'type' => 'textarea', 'group' => 'seo', 'label' => 'Description SEO', 'description' => 'Description pour les moteurs de recherche', 'sort_order' => 1],
            ['key' => 'meta_keywords', 'value' => 'nature, bio, bien-être, produits naturels', 'type' => 'text', 'group' => 'seo', 'label' => 'Mots-clés SEO', 'description' => 'Mots-clés pour le référencement', 'sort_order' => 2],
        ];

        foreach ($defaultSettings as $setting) {
            Setting::create($setting);
        }
    }
}
