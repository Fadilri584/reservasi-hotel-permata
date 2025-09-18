<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Daftar semua admin
    public function index()
    {
        $admins = Admin::latest()->get();
        return view('admin.admins.index', compact('admins'));
    }

    // Form tambah admin
    public function create()
    {
        return view('admin.admins.create');
    }

    // Simpan admin baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
        ]);

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admins.index')->with('success', 'Admin berhasil ditambahkan!');
    }

    // Form edit admin
    public function edit(Admin $admin)
    {
        return view('admin.admins.edit', compact('admin'));
    }

    // Update admin
    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $admin->name = $request->name;
        $admin->email = $request->email;

        // Hanya update password jika diisi
        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->route('admins.index')->with('success', 'Admin berhasil diperbarui!');
    }

    // Hapus admin
    public function destroy(Admin $admin)
    {
        // Cegah admin menghapus diri sendiri
        if (Auth::guard('admin')->id() == $admin->id) {
            return redirect()->route('admins.index')->with('error', 'Tidak bisa menghapus akun sendiri!');
        }

        $admin->delete();
        return redirect()->route('admins.index')->with('success', 'Admin berhasil dihapus!');
    }

    // Profil admin yang login
    public function profile()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.admins.profile', compact('admin'));
    }

    // Update profil admin yang login (cek password lama)
    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'current_password' => 'required_with:password',
            'password' => 'nullable|min:6|confirmed',
        ]);

        // Cek password lama jika password baru diisi
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $admin->password)) {
                return back()->withErrors(['current_password' => 'Password lama tidak sesuai!']);
            }
            $admin->password = Hash::make($request->password);
        }

        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->save();

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
