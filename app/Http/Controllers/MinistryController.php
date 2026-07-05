<?php

namespace App\Http\Controllers;

use App\Models\Ministry;
use Illuminate\Http\Request;

class MinistryController extends Controller
{
    public function index()
    {
        $ministries = Ministry::where('is_active', true)->orderBy('order')->get();
        return view('ministries.index', compact('ministries'));
    }

    public function show($id)
    {
        $ministry = Ministry::findOrFail($id);
        return view('ministries.show', compact('ministry'));
    }
}
