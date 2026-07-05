<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PrayerRequest;

class PrayerRequestController extends Controller
{
    // Display all approved prayer requests
    public function index()
    {
        $prayerRequests = PrayerRequest::where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('prayer', compact('prayerRequests'));
    }

    // Store a new prayer request
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'request' => 'required|string',
        ]);

        PrayerRequest::create([
            'name' => $request->has('is_anonymous') ? null : $request->input('name'),
            'email' => $request->has('is_anonymous') ? null : $request->input('email'),
            'request' => $request->input('request'), // <-- use input() here
            'is_anonymous' => $request->has('is_anonymous'),
            'is_approved' => false, // Admin approval needed
        ]);

        return back()->with('success', 'Thank you! Your prayer request has been received and is awaiting approval.');
    }
}
