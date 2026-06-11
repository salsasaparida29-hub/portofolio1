<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Contact;

class PortfolioController extends Controller
{
    public function index()
    {
        $profil      = Profil::first();
        $skills      = Skill::all();
        $experiences = Experience::all();
        $projects    = Project::all();
        $contacts    = Contact::all();

        return view('pages.portfolio', compact(
            'profil', 'skills', 'experiences', 'projects', 'contacts'
        ));
    }
}
