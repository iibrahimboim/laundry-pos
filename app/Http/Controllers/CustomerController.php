<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function __construct(private ActivityLogger $activityLogger)
    {
    }

    public function index(Request $request)
    {
        $query = Customer::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $customers = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'name.max' => 'Nama pelanggan maksimal 255 karakter.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'address.max' => 'Alamat maksimal 1000 karakter.',
        ]);

        $customer = DB::transaction(function () use ($validated) {
            $customer = Customer::create($validated);

            $this->activityLogger->log(
                activity: 'customer.created',
                description: "Pelanggan {$customer->name} berhasil ditambahkan.",
                subject: $customer,
                newValues: [
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                    'address' => $customer->address,
                ],
            );

            return $customer;
        });

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Pelanggan berhasil ditambahkan.', 'data' => $customer], 201);
        }

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Customer $customer)
    {
        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'data' => $customer]);
        }

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        abort_unless(request()->user()?->isAdmin(), 403);

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'data' => $customer]);
        }

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'name.max' => 'Nama pelanggan maksimal 255 karakter.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'address.max' => 'Alamat maksimal 1000 karakter.',
        ]);

        $fields = ['name', 'phone', 'address'];
        $originalValues = $customer->only($fields);

        $customer->fill($validated);
        $dirtyFields = array_intersect(array_keys($customer->getDirty()), $fields);

        if ($dirtyFields !== []) {
            DB::transaction(function () use ($customer, $originalValues, $dirtyFields) {
                $customer->save();

                $oldValues = [];
                $newValues = [];

                foreach ($dirtyFields as $field) {
                    $oldValues[$field] = $originalValues[$field];
                    $newValues[$field] = $customer->{$field};
                }

                $this->activityLogger->log(
                    activity: 'customer.updated',
                    description: "Data pelanggan {$customer->name} berhasil diperbarui.",
                    subject: $customer,
                    oldValues: $oldValues,
                    newValues: $newValues,
                );
            });
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Data pelanggan berhasil diperbarui.', 'data' => $customer->fresh()]);
        }

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Request $request, Customer $customer)
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $oldValues = [
            'name' => $customer->name,
            'phone' => $customer->phone,
            'address' => $customer->address,
        ];

        DB::transaction(function () use ($customer, $oldValues) {
            $customer->delete();

            $this->activityLogger->log(
                activity: 'customer.deleted',
                description: "Pelanggan {$customer->name} berhasil dihapus dari daftar aktif.",
                subject: $customer,
                oldValues: $oldValues,
            );
        });

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Data pelanggan berhasil dihapus.']);
        }

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
