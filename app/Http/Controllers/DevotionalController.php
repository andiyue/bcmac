<?php

namespace App\Http\Controllers;

use App\Models\Devotional;
use Illuminate\Http\Request;

class DevotionalController extends Controller
{
    public function index()
    {
        $devotionals = Devotional::orderBy('devotional_date', 'desc')->paginate(10);
        return view('devotionals.index', compact('devotionals'));

    }

    public function today()
    {
        $devotional = Devotional::whereDate('devotional_date', today())
            ->first();

        return view('devotionals.today', compact('devotional'));
    }

    public function show($id)
    {
        $devotional = Devotional::findOrFail($id);
        return view('devotionals.show', compact('devotional'));
    }

}
