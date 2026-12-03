<?php

namespace App\Http\Controllers;

use App\Models\ClothingType;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClothingTypeController extends Controller
{
    public function __construct(
        private ActivityLogger $activityLogger
    ) {}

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
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ], [
            'name.required' => 'Nama jenis pakaian wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
        ]);

        $clothingType = DB::transaction(function () use ($validated) {
            $clothingType = ClothingType::create($validated);

            $this->activityLogger->log(
                activity: 'clothing_type.created',
                description: "Jenis pakaian {$clothingType->name} berhasil ditambahkan.",
                subject: $clothingType,
                newValues: [
                    'name' => $clothingType->name,
                    'price' => $this->normalizeDecimal($clothingType->price),
                ],
            );

            return $clothingType;
        });

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Jenis pakaian berhasil ditambahkan.', 'data' => $clothingType], 201);
        }

        return redirect()->route('clothing-types.index')->with('success', 'Jenis pakaian berhasil ditambahkan.');
    }

    public function show(ClothingType $clothingType)
    {
        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'data' => $clothingType]);
        }

        return redirect()->route('clothing-types.edit', $clothingType);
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
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ], [
            'name.required' => 'Nama jenis pakaian wajib diisi.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
        ]);

        $originalName = $clothingType->name;
        $originalPrice = $this->normalizeDecimal($clothingType->price);

        $normalizedValidated = [
            'name' => $validated['name'],
            'price' => $this->normalizeDecimal($validated['price']),
        ];

        $oldValues = [];
        $newValues = [];

        if ($originalName !== $normalizedValidated['name']) {
            $oldValues['name'] = $originalName;
            $newValues['name'] = $normalizedValidated['name'];
        }

        if ($originalPrice !== $normalizedValidated['price']) {
            $oldValues['price'] = $originalPrice;
            $newValues['price'] = $normalizedValidated['price'];
        }

        if ($newValues !== []) {
            DB::transaction(function () use ($clothingType, $normalizedValidated, $oldValues, $newValues) {
                $clothingType->update($normalizedValidated);

                $this->activityLogger->log(
                    activity: 'clothing_type.updated',
                    description: "Jenis pakaian {$clothingType->name} berhasil diperbarui.",
                    subject: $clothingType,
                    oldValues: $oldValues,
                    newValues: $newValues,
                );
            });
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Jenis pakaian berhasil diperbarui.', 'data' => $clothingType->fresh()]);
        }

        return redirect()->route('clothing-types.index')->with('success', 'Jenis pakaian berhasil diperbarui.');
    }

    public function destroy(Request $request, ClothingType $clothingType)
    {
        $oldValues = [
            'name' => $clothingType->name,
            'price' => $this->normalizeDecimal($clothingType->price),
        ];

        DB::transaction(function () use ($clothingType, $oldValues) {
            $clothingType->delete();

            $this->activityLogger->log(
                activity: 'clothing_type.deleted',
                description: "Jenis pakaian {$clothingType->name} berhasil dihapus dari daftar aktif.",
                subject: $clothingType,
                oldValues: $oldValues,
            );
        });

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Jenis pakaian berhasil dihapus.']);
        }

        return redirect()->route('clothing-types.index')->with('success', 'Jenis pakaian berhasil dihapus.');
    }

    private function normalizeDecimal(mixed $value): string
    {
        return number_format((float) $value, 2, '.', '');
    }
}
