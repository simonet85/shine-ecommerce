<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display the about page
     */
    public function index()
    {
        // Récupérer la page about avec ses sections
        $page = Page::with('sections')->where('slug', 'about')->where('active', true)->first();
        
        // Récupérer les membres de l'équipe seulement si la section équipe est active
        $teamMembers = collect();
        $teamSection = $page ? $page->sections->where('type', 'team')->first() : null;
        
        if ($teamSection && $teamSection->active) {
            $teamMembers = TeamMember::where('is_active', true)
                ->orderBy('order')
                ->take(3)
                ->get();
        }

        return view('pages.about', compact('page', 'teamMembers'));
    }
}
