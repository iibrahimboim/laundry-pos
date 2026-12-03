<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function __construct(private ActivityLogger $activityLogger)
    {
    }

    public function create(Request $request)
    {
        $query = User::query()->select(['id', 'name', 'email', 'role', 'created_at']);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('auth.register', compact('users', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required', 'in:admin,cashier'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'role.required' => 'Peran wajib dipilih.',
            'role.in' => 'Peran yang dipilih tidak valid.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create($validated);

            $this->activityLogger->log(
                activity: 'user.created',
                description: "Akun pengguna {$user->name} ({$user->role}) berhasil ditambahkan.",
                subject: $user,
                newValues: [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            );

            return $user;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Akun pengguna berhasil dibuat.',
                'data' => $user->only(['id', 'name', 'email', 'role']),
            ], 201);
        }

        return redirect()->route('register')->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return response()->json([
            'success' => true,
            'data' => $user->only(['id', 'name', 'email', 'role']),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'role' => ['required', 'in:admin,cashier'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'role.required' => 'Peran wajib dipilih.',
            'role.in' => 'Peran yang dipilih tidak valid.',
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat mengubah peran akun Anda sendiri menjadi Kasir.',
                'errors' => ['role' => ['Anda tidak dapat mengubah peran akun Anda sendiri menjadi Kasir.']],
            ], 422);
        }

        $trackedFields = ['name', 'email', 'role'];
        $originalValues = $user->only($trackedFields);
        $passwordChanged = filled($validated['password'] ?? null);

        $updatePayload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if ($passwordChanged) {
            $updatePayload['password'] = $validated['password'];
        }

        $oldValues = [];
        $newValues = [];
        foreach ($trackedFields as $field) {
            if ($originalValues[$field] !== $updatePayload[$field]) {
                $oldValues[$field] = $originalValues[$field];
                $newValues[$field] = $updatePayload[$field];
            }
        }

        if ($newValues !== [] || $passwordChanged) {
            DB::transaction(function () use ($user, $updatePayload, $oldValues, $newValues, $passwordChanged) {
                $user->update($updatePayload);

                $desc = "Data pengguna {$user->name} berhasil diperbarui";
                if ($passwordChanged) {
                    $desc .= ' (termasuk kata sandi)';
                }
                $desc .= '.';

                $this->activityLogger->log(
                    activity: 'user.updated',
                    description: $desc,
                    subject: $user,
                    oldValues: $oldValues !== [] ? $oldValues : null,
                    newValues: $newValues !== [] ? $newValues : null,
                );
            });
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data pengguna berhasil diperbarui.',
                'data' => $user->fresh()->only(['id', 'name', 'email', 'role']),
            ]);
        }

        return redirect()->route('register')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun yang sedang digunakan.',
            ], 422);
        }

        $oldValues = $user->only(['name', 'email', 'role']);

        DB::transaction(function () use ($user, $oldValues) {
            $user->delete();

            $this->activityLogger->log(
                activity: 'user.deleted',
                description: "Akun pengguna {$oldValues['name']} ({$oldValues['email']}) berhasil dihapus.",
                subject: $user,
                oldValues: $oldValues,
            );
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Akun pengguna berhasil dihapus.',
            ]);
        }

        return redirect()->route('register')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
