<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sermon;
use App\Models\Event;
use App\Models\Ministry;
use App\Models\Devotional;
use App\Models\ContactMessage;
use App\Models\PrayerRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'sermons' => Sermon::count(),
            'events' => Event::count(),
            'ministries' => Ministry::count(),
            'devotionals' => Devotional::count(),
            'messages' => ContactMessage::where('is_read', false)->count(),
            'prayer_requests' => PrayerRequest::where('is_approved', false)->count(),
        ];

        $recentSermons = Sermon::orderBy('created_at', 'desc')->limit(5)->get();
        $upcomingEvents = Event::where('is_upcoming', true)
            ->orderBy('event_date', 'asc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentSermons', 'upcomingEvents'));
    }
}
