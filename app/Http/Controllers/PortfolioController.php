<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Contact;

class PortfolioController extends Controller
{
    public function index()
    {
        $userId = 1;

        $profile = Profile::where('user_id', $userId)->first();
        $skills = Skill::where('user_id', $userId)->get();
        $experiences = Experience::where('user_id', $userId)->get();
        $projects = Project::where('user_id', $userId)->get();
        $contacts = Contact::where('user_id', $userId)->get();

        return view('user', compact(
            'profile',
            'skills',
            'experiences',
            'projects',
            'contacts'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
