<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sermon;
use Illuminate\Http\Request;

class SermonController extends Controller
{
    public function index()
    {
        $sermons = Sermon::orderBy('sermon_date', 'desc')->paginate(10);
        return view('admin.sermons.index', compact('sermons'));
    }

    public function create()
    {
        return view('admin.sermons.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'preacher' => 'required|string|max:255',
            'sermon_date' => 'required|date',
            'description' => 'nullable|string',
            'video_link' => 'nullable|string|max:255',
            'category' => 'required|string',
            'is_featured' => 'boolean',
        ]);

        Sermon::create($validated);

        return redirect()->route('admin.sermons.index')
            ->with('success', 'Sermon created successfully!');
    }

    public function edit(Sermon $sermon)
    {
        return view('admin.sermons.edit', compact('sermon'));
    }

    public function update(Request $request, Sermon $sermon)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'preacher' => 'required|string|max:255',
            'sermon_date' => 'required|date',
            'description' => 'nullable|string',
            'video_link' => 'nullable|string|max:255',
            'category' => 'required|string',
            'is_featured' => 'boolean',
        ]);

        $sermon->update($validated);

        return redirect()->route('admin.sermons.index')
            ->with('success', 'Sermon updated successfully!');
    }

    public function destroy(Sermon $sermon)
    {
        $sermon->delete();

        return redirect()->route('admin.sermons.index')
            ->with('success', 'Sermon deleted successfully!');
    }
}
