<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Leader;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        $leaders = Leader::where('is_active', true)->orderBy('order')->get();
        
        return view('about', compact('settings', 'leaders'));
    }
}
