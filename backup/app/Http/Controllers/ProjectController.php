<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->paginate(9);
        return view('pages.projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        return view('pages.projects.show', compact('project'));
    }
}
