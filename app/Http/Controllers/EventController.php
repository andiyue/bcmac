<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $upcomingEvents = Event::where('is_upcoming', true)->orderBy('event_date', 'asc')->get();
        $pastEvents = Event::where('is_upcoming', false)->orderBy('event_date', 'desc')->get();
        
        return view('events.index', compact('upcomingEvents', 'pastEvents'));
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);
        return view('events.show', compact('event'));
    }
}
