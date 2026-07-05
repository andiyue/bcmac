<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderBy('week_start_date', 'desc')->paginate(12);
        return view('gallery.index', compact('galleries'));
    }

    public function show($id)
    {
        $gallery = Gallery::with('images')->findOrFail($id);
        return view('gallery.show', compact('gallery'));
    }
}
