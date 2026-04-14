<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroImage;
use App\Models\Laboratory;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        $laboratories = Laboratory::all();
        $facilities = Facility::all();
        $videoProfile = \App\Models\VideoProfile::where('is_active', true)->latest()->first();
        $studentWorks = \App\Models\StudentWork::latest()->take(6)->get();
        $news = \App\Models\News::latest()->take(3)->get();
        $announcements = \App\Models\Announcement::where('is_active', true)->orderBy('event_date', 'asc')->take(5)->get();
        $heroImages = HeroImage::where('is_active', true)->orderBy('position')->orderBy('sort_order')->get();
        return view('welcome', compact('laboratories', 'facilities', 'videoProfile', 'studentWorks', 'news', 'announcements', 'heroImages'));
    }
}
