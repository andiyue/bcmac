<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Leader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LeaderController extends Controller
{
    public function index()
    {
        $leaders = Leader::orderBy('order')->paginate(10);
        return view('admin.leaders.index', compact('leaders'));
    }

    public function create()
    {
        return view('admin.leaders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('leaders', 'public');
        }

        Leader::create($validated);

        return redirect()->route('admin.leaders.index')
            ->with('success', 'Leader created successfully!');
    }

    public function edit(Leader $leader)
    {
        return view('admin.leaders.edit', compact('leader'));
    }

    public function update(Request $request, Leader $leader)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Handle photo update
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($leader->photo && Storage::disk('public')->exists($leader->photo)) {
                Storage::disk('public')->delete($leader->photo);
            }

            $validated['photo'] = $request->file('photo')->store('leaders', 'public');
        }

        $leader->update($validated);

        return redirect()->route('admin.leaders.index')
            ->with('success', 'Leader updated successfully!');
    }

    public function destroy(Leader $leader)
    {
        // Delete photo from storage
        if ($leader->photo && Storage::disk('public')->exists($leader->photo)) {
            Storage::disk('public')->delete($leader->photo);
        }

        $leader->delete();

        return redirect()->route('admin.leaders.index')
            ->with('success', 'Leader deleted successfully!');
    }
}
