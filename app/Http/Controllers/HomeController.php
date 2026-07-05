<?php

namespace App\Http\Controllers;

use App\Models\Sermon;
use App\Models\Event;
use App\Models\Devotional;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Featured upcoming events
        $featuredEvents = Event::where('is_upcoming', true)
            ->where('is_featured', true)
            ->orderBy('event_date', 'asc')
            ->limit(3)
            ->get();

        // Latest sermons
        $latestSermons = Sermon::orderBy('sermon_date', 'desc')
            ->limit(3)
            ->get();

        // ✅ Get the most recent devotional
        $latestDevotional = Devotional::latest('devotional_date')->first();

        // Pass everything to the view
        return view('home', compact('featuredEvents', 'latestSermons', 'latestDevotional'));
    }
}
