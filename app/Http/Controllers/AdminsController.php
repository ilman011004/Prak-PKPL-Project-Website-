<?php

namespace App\Http\Controllers;

use App\Models\Admins;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminsController extends Controller
{
    /**
     * 🔹 Tampilkan daftar semua admin
     */
    public function index()
    {
        $admins = Admins::all();
        return view('admins.index', compact('admins'));
    }

    /**
     * 🔹 Form tambah admin baru
     */
    public function create()
    {
        return view('admins.create');
    }

    /**
     * 🔹 Proses simpan admin baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
        ]);

        Admins::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admins.index')
                         ->with('success', 'Admin berhasil ditambahkan.');
    }

    /**
     * 🔹 Detail admin tertentu
     */
    public function show($id)
    {
        $admin = Admins::findOrFail($id);
        return view('admins.show', compact('admin'));
    }

    /**
     * 🔹 Form edit admin
     */
    public function edit($id)
    {
        $admin = Admins::findOrFail($id);
        return view('admins.edit', compact('admin'));
    }

    /**
     * 🔹 Proses update data admin
     */
    public function update(Request $request, $id)
    {
        $admin = Admins::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:admins,email,' . $admin->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->route('admins.index')
                         ->with('success', 'Data admin berhasil diperbarui.');
    }

    /**
     * 🔹 Hapus admin
     */
    public function destroy($id)
    {
        $admin = Admins::findOrFail($id);
        $admin->delete();

        return redirect()->route('admins.index')
                         ->with('success', 'Admin berhasil dihapus.');
    }

    /**
     * 🔹 Form registrasi (untuk public)
     */
    public function showRegisterForm()
    {
        return view('auth.register'); 
        // File ada di resources/views/auth/register.blade.php
    }

    /**
     * 🔹 Proses registrasi admin baru (via halaman register)
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
        ]);

        Admins::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')
                         ->with('success', 'Registrasi berhasil, silakan login!');
    }
}
