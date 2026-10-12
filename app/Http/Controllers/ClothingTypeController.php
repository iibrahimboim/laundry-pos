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
        ], [
            'name.required' => 'Nama jenis pakaian wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
        ]);

        $clothingType = ClothingType::create($validated);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Jenis pakaian berhasil ditambahkan.', 'data' => $clothingType], 201);
        }

        return redirect()->route('clothing-types.index')->with('success', 'Jenis pakaian berhasil ditambahkan.');
    }

    public function edit(ClothingType $clothingType)
    {
        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'data' => $clothingType]);
        }

        return view('clothing-types.edit', compact('clothingType'));
    }

    public function update(Request $request, ClothingType $clothingType)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ], [
            'name.required' => 'Nama jenis pakaian wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
        ]);

        $clothingType->update($validated);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Jenis pakaian berhasil diperbarui.', 'data' => $clothingType->fresh()]);
        }

        return redirect()->route('clothing-types.index')->with('success', 'Jenis pakaian berhasil diperbarui.');
    }

    public function destroy(Request $request, ClothingType $clothingType)
    {
        $clothingType->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Jenis pakaian berhasil dihapus.']);
        }

        return redirect()->route('clothing-types.index')->with('success', 'Jenis pakaian berhasil dihapus.');
    }
}
