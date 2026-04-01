<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Helpers\LogHelper; // ✅ TAMBAHAN

class UserController extends Controller
{
    // READ
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    // FORM CREATE
    public function create()
    {
        return view('users.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:admin,pengguna,peminjam',
            'password' => 'required|min:6'
        ]);

        User::create([ 
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        // ✅ LOG TAMBAH USER
        LogHelper::catat('Menambahkan user: ' . $request->name, 'create');

        return redirect()->route('users.index')
            ->with('success','User berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // UPDATE DATA
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required|in:admin,pengguna,peminjam',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        // ✅ LOG UPDATE USER
        LogHelper::catat('Mengupdate user: ' . $user->name, 'update');

        return redirect()->route('users.index')
            ->with('success','User berhasil diupdate');
    }

    // HAPUS DATA
    public function destroy(User $user)
    {
        // ✅ LOG HAPUS USER
        LogHelper::catat('Menghapus user: ' . $user->name, 'delete');

        $user->delete();

        return redirect()->route('users.index')
            ->with('success','User berhasil dihapus');
    }
}