<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUs;
use App\Models\Team;

class AboutusController extends Controller
{
public function aboutUs()
{
    $aboutus = AboutUs::all(); 
    $teams = Team::where('status', 1)
            ->whereNull('deleted_at')
            ->orderBy('position', 'asc')
            ->orderBy('id', 'desc')
            ->get();
    return view('website.about.about-us', compact('aboutus','teams'));
}

}
