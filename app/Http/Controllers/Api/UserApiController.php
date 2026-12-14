<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserApiController extends Controller
{
    public function index()
    {
        $users = User::select(
            'id',
            'name',
            'email',
            'phone',
            'role',
            'is_active',
            'created_at'
        )
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'message' => 'Daftar akun berhasil diambil.',
            'data' => $users,
        ], 200);
    }

    public function show(int $id)
    {
        $user = User::select(
            'id',
            'name',
            'email',
            'phone',
            'role',
            'is_active',
            'created_at'
        )->find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Detail akun berhasil diambil.',
            'data' => $user,
        ], 200);
    }

    public function store(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim($request->email ?? '')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['nullable', 'string', 'max:25'],
            'role' => ['required', Rule::in(['admin', 'kasir', 'customer'])],
            'is_active' => ['required', 'boolean'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json([
            'message' => 'Akun berhasil ditambahkan.',
            'data' => $user->only([
                'id',
                'name',
                'email',
                'phone',
                'role',
                'is_active',
                'created_at',
            ]),
        ], 201);
    }

    // Mengubah data akun
    public function update(Request $request, int $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan.',
            ], 404);
        }

        $request->merge([
            'email' => strtolower(trim($request->email ?? $user->email)),
        ]);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:25'],
            'role' => ['sometimes', 'required', Rule::in(['admin', 'kasir', 'customer'])],
            'is_active' => ['sometimes', 'required', 'boolean'],
        ]);

        if (
            auth()->id() === $user->id &&
            (
                ($validated['role'] ?? $user->role) !== 'admin' ||
                (int) ($validated['is_active'] ?? $user->is_active) !== 1
            )
        ) {
            return response()->json([
                'message' => 'Admin tidak dapat mengubah role atau menonaktifkan akunnya sendiri.',
            ], 403);
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'message' => 'Akun berhasil diperbarui.',
            'data' => $user->only([
                'id',
                'name',
                'email',
                'phone',
                'role',
                'is_active',
                'created_at',
            ]),
        ], 200);
    }

    public function destroy(int $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'User tidak ditemukan.',
            ], 404);
        }

        if (auth()->id() === $user->id) {
            return response()->json([
                'message' => 'Admin tidak dapat menghapus akunnya sendiri.',
            ], 403);
        }

        if (
            $user->role === 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return response()->json([
                'message' => 'Admin terakhir tidak dapat dihapus.',
            ], 403);
        }

        $user->delete();

        return response()->json([
            'message' => 'Akun berhasil dihapus.',
        ], 200);
    }
}