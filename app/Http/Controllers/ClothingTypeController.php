<?php

namespace App\Http\Controllers;

use App\Models\ClothingType;
use Illuminate\Http\Request;

class ClothingTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = ClothingType::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $clothingTypes = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('clothing-types.index', compact('clothingTypes', 'search'));
    }

    public function create()
    {
        return view('clothing-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        ClothingType::create($validated);

        return redirect()->route('clothing-types.index')
                         ->with('success', 'Clothing type added successfully.');
    }

    public function edit(ClothingType $clothingType)
    {
        return view('clothing-types.edit', compact('clothingType'));
    }

    public function update(Request $request, ClothingType $clothingType)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $clothingType->update($validated);

        return redirect()->route('clothing-types.index')
                         ->with('success', 'Clothing type updated successfully.');
    }

    public function destroy(ClothingType $clothingType)
    {
        $clothingType->delete();

        return redirect()->route('clothing-types.index')
                         ->with('success', 'Clothing type deleted successfully.');
    }
}
