<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role; //

class UserController extends Controller
{
    /**
     * Menampilkan semua data user.
     */
    public function index()
    {
        $users = User::with('roles')->latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar data user',
            'data' => $users
        ], 200);
    }

    /**
     * Menyimpan user baru dan assign role.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:100|unique:users',
            'email' => 'required|email|max:100|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|string|exists:roles,name',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->role);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dibuat',
            'data' => $user->load('roles')
        ], 201);
    }

    /**
     * Menampilkan detail satu user beserta roles.
     */
    public function show(User $user)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail data user',
            'data' => $user->load('roles')
        ], 200);
    }

    /**
     * Mengupdate data user dan role-nya.
     */
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:100',
            'username' => 'sometimes|required|string|max:100|unique:users,username,' . $user->id,
            'email' => 'sometimes|required|email|max:100|unique:users,email,' . $user->id,
            'password' => 'sometimes|nullable|min:6',
            'role' => 'sometimes|required|string|exists:roles,name',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user->update($request->only('name', 'username', 'email'));
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        if ($request->has('role')) {
            $user->syncRoles([$request->role]);
        }

        return response()->json([
            'success' => true,
            'message' => 'User berhasil diupdate',
            'data' => $user->load('roles')
        ], 200);
    }

    /**
     * Hapus data user.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus',
        ], 200);
    }
}