<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageNotification;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        $settings = Setting::whereIn('key', ['email', 'phone', 'address'])
            ->get()
            ->keyBy('key');
        
        return view('contact', compact('settings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:5000',
        ]);

        // Save to database
        $contact = ContactMessage::create($validated);
        
        Log::info('Contact message saved', ['id' => $contact->id]);

        // Send email notification sa admin
        try {
            $adminEmail = config('mail.admin_email');
            Log::info('Attempting to send email to: ' . $adminEmail);
            
            Mail::to($adminEmail)->send(new ContactMessageNotification($contact));
            
            Log::info('Email sent successfully');
        } catch (\Exception $e) {
            Log::error('Failed to send contact notification: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
        }

        return back()->with('success', 'Thank you for your message! We will get back to you soon.');
    }
}