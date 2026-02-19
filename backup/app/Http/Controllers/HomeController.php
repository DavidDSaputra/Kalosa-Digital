<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\Blog;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::take(6)->get();
        $projects = Project::latest()->take(6)->get();
        $testimonials = Testimonial::latest()->take(5)->get();

        return view('home', compact('services', 'projects', 'testimonials'));
    }

    public function about()
    {
        return view('pages.about');
    }
}
