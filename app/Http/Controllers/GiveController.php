<?php

namespace App\Http\Controllers;

use App\Models\Giving;
use Illuminate\Http\Request;

class GiveController extends Controller
{
    public function index()
    {
        $givings = Giving::where('is_active', true)->orderBy('order')->get();
        return view('give', compact('givings'));
    }
}
