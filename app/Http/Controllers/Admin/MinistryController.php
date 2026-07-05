<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ministry;
use Illuminate\Http\Request;

class MinistryController extends Controller
{
    public function index()
    {
        $ministries = Ministry::orderBy('order')->paginate(10);
        return view('admin.ministries.index', compact('ministries'));
    }

    public function create()
    {
        return view('admin.ministries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'ministry_head' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
            'schedule' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        Ministry::create($validated);

        return redirect()->route('admin.ministries.index')
            ->with('success', 'Ministry created successfully!');
    }

    public function edit(Ministry $ministry)
    {
        return view('admin.ministries.edit', compact('ministry'));
    }

    public function update(Request $request, Ministry $ministry)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'ministry_head' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email',
            'schedule' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $ministry->update($validated);

        return redirect()->route('admin.ministries.index')
            ->with('success', 'Ministry updated successfully!');
    }

    public function destroy(Ministry $ministry)
    {
        $ministry->delete();

        return redirect()->route('admin.ministries.index')
            ->with('success', 'Ministry deleted successfully!');
    }
}
