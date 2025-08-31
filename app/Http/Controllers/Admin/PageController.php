<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = Page::with('sections')->get();
        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|unique:pages',
            'title' => 'required|string|max:255',
            'hero_title' => 'nullable|string',
            'hero_subtitle' => 'nullable|string',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'content' => 'nullable|string',
            'cta_text' => 'nullable|string|max:255',
            'cta_url' => 'nullable|string|max:255',
            'active' => 'boolean',
        ]);

        if ($request->hasFile('hero_image')) {
            $validated['hero_image'] = $request->file('hero_image')->store('pages', 'public');
        }

        $page = Page::create($validated);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Page $page)
    {
        $page->load('sections');
        return view('admin.pages.show', compact('page'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Page $page)
    {
        $page->load('sections');
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'hero_title' => 'nullable|string',
            'hero_subtitle' => 'nullable|string',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'content' => 'nullable|string',
            'cta_text' => 'nullable|string|max:255',
            'cta_url' => 'nullable|string|max:255',
            'active' => 'boolean',
        ]);

        if ($request->hasFile('hero_image')) {
            if ($page->hero_image && Storage::disk('public')->exists($page->hero_image)) {
                Storage::disk('public')->delete($page->hero_image);
            }
            $validated['hero_image'] = $request->file('hero_image')->store('pages', 'public');
        }

        $page->update($validated);

        // Update sections
        $sections = $request->input('sections', []);
        
        foreach ($sections as $sectionId => $sectionData) {
            $section = PageSection::find($sectionId);
            if ($section && $section->page_id === $page->id) {
                $section->update([
                    'title' => $sectionData['title'] ?? $section->title,
                    'content' => $sectionData['content'] ?? $section->content,
                    'active' => isset($sectionData['active']),
                    'cards' => $sectionData['cards'] ?? $section->cards,
                ]);

                // Handle image upload for section
                if (isset($sectionData['image']) && $sectionData['image'] instanceof \Illuminate\Http\UploadedFile) {
                    if ($section->image && Storage::disk('public')->exists($section->image)) {
                        Storage::disk('public')->delete($section->image);
                    }
                    $section->image = $sectionData['image']->store('sections', 'public');
                    $section->save();
                }
            }
        }

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page et sections mises à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Page $page)
    {
        if ($page->hero_image && Storage::disk('public')->exists($page->hero_image)) {
            Storage::disk('public')->delete($page->hero_image);
        }

        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page supprimée avec succès.');
    }

    /**
     * Update page sections
     */
    public function updateSections(Request $request, Page $page)
    {
        $sections = $request->input('sections', []);

        foreach ($sections as $sectionData) {
            if (isset($sectionData['id'])) {
                $section = PageSection::find($sectionData['id']);
                if ($section) {
                    $section->update([
                        'title' => $sectionData['title'] ?? '',
                        'content' => $sectionData['content'] ?? '',
                        'active' => $sectionData['active'] ?? true,
                        'order' => $sectionData['order'] ?? 0,
                    ]);

                    // Handle image upload for section
                    if (isset($sectionData['image']) && $sectionData['image'] instanceof \Illuminate\Http\UploadedFile) {
                        if ($section->image && Storage::disk('public')->exists($section->image)) {
                            Storage::disk('public')->delete($section->image);
                        }
                        $section->image = $sectionData['image']->store('sections', 'public');
                        $section->save();
                    }

                    // Handle cards for sections
                    if (isset($sectionData['cards'])) {
                        $section->cards = $sectionData['cards'];
                        $section->save();
                    }
                }
            } else {
                // Create new section
                PageSection::create([
                    'page_id' => $page->id,
                    'type' => $sectionData['type'] ?? 'content',
                    'title' => $sectionData['title'] ?? '',
                    'content' => $sectionData['content'] ?? '',
                    'active' => $sectionData['active'] ?? true,
                    'order' => $sectionData['order'] ?? 0,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Sections mises à jour avec succès.');
    }
}
