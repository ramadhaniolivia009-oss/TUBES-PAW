<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserApiController extends Controller
{
    public function index(Request $request)
    {
        $actor = $request->user();
        if ($actor && $actor->role !== 'admin') {
            return response()->json([
                'message' => 'Akses ditolak: customer tidak dapat mengakses daftar internal admin.',
            ], 403);
        }

        $users = User::select('id', 'name', 'email', 'phone', 'role', 'is_active', 'created_at')
            ->orderByDesc('id')
            ->get();

        return response()->json(['data' => $users], 200);
    }

    public function show(Request $request, int $id)
    {
        $actor = $request->user();
        if ($actor && $actor->role !== 'admin' && (int)$actor->id !== $id) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        $user = User::select('id', 'name', 'email', 'phone', 'role', 'is_active', 'created_at')
            ->find($id);

        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $user], 200);
    }
}