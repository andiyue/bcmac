<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Giving;
use Illuminate\Http\Request;

class GivingController extends Controller
{
    public function index()
    {
        $givings = Giving::orderBy('order')->paginate(10);
        return view('admin.giving.index', compact('givings'));
    }

    public function create()
    {
        return view('admin.giving.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'account_name' => 'nullable|string',
            'account_number' => 'nullable|string',
            'instructions' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        Giving::create($validated);

        return redirect()->route('admin.giving.index')
            ->with('success', 'Giving method created successfully!');
    }

    public function edit(Giving $giving)
    {
        return view('admin.giving.edit', compact('giving'));
    }

    public function update(Request $request, Giving $giving)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string',
            'account_name' => 'nullable|string',
            'account_number' => 'nullable|string',
            'instructions' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        $giving->update($validated);

        return redirect()->route('admin.giving.index')
            ->with('success', 'Giving method updated successfully!');
    }

    public function destroy(Giving $giving)
    {
        $giving->delete();

        return redirect()->route('admin.giving.index')
            ->with('success', 'Giving method deleted successfully!');
    }
}
