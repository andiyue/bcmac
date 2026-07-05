<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Devotional;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DevotionalController extends Controller
{
    public function index()
    {
        $devotionals = Devotional::orderBy('devotional_date', 'desc')->paginate(10);
        return view('admin.devotionals.index', compact('devotionals'));
    }

    public function create()
    {
        return view('admin.devotionals.create');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'scripture' => 'required|string',
                'message' => 'required|string',
                'reflection' => 'nullable|string',
                'author' => 'nullable|string|max:255',
                'devotional_date' => 'required|date|unique:devotionals',
                'verse_image' => 'nullable|string',
            ]);

            // Handle checkbox
            $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;

            // Keep base64 image as-is (no file saving needed)
            // It will be stored directly in the database
            
            Devotional::create($validated);

            return redirect()->route('admin.devotionals.index')
                ->with('success', 'Devotional created successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error:', $e->errors());
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            Log::error('Store Error:', ['message' => $e->getMessage()]);
            return back()->with('error', 'Failed to create devotional: ' . $e->getMessage())->withInput();
        }
    }

    public function edit(Devotional $devotional)
    {
        return view('admin.devotionals.edit', compact('devotional'));
    }

    public function update(Request $request, Devotional $devotional)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'scripture' => 'required|string',
                'message' => 'required|string',
                'reflection' => 'nullable|string',
                'author' => 'nullable|string|max:255',
                'devotional_date' => 'required|date|unique:devotionals,devotional_date,' . $devotional->id,
                'verse_image' => 'nullable|string',
            ]);

            $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;

            $devotional->update($validated);

            return redirect()->route('admin.devotionals.index')
                ->with('success', 'Devotional updated successfully!');

        } catch (\Exception $e) {
            Log::error('Update Error:', ['message' => $e->getMessage()]);
            return back()->with('error', 'Failed to update devotional: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Devotional $devotional)
    {
        $devotional->delete();

        return redirect()->route('admin.devotionals.index')
            ->with('success', 'Devotional deleted successfully!');
    }
}