<?php

namespace App\Http\Controllers;

use App\Models\Sermon;
use Illuminate\Http\Request;

class SermonController extends Controller
{
    public function index()
    {
        $sermons = Sermon::orderBy('sermon_date', 'desc')->paginate(10);
        return view('sermons.index', compact('sermons'));
    }

    public function show($id)
    {
        $sermon = Sermon::findOrFail($id);
        return view('sermons.show', compact('sermon'));
    }
}
