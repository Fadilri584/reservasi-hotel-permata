<?php

// app/Http/Controllers/GuestController.php
namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::latest()->get();
        return view('admin.guests.index', compact('guests'));
    }

    public function create()
    {
        return view('admin.guests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:guests',
            'nomor_hp' => 'required',
            'alamat' => 'required',
            'foto_identitas' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_identitas')) {
            $validated['foto_identitas'] = $request->file('foto_identitas')->store('identitas', 'public');
        }

        Guest::create($validated);
        return redirect()->route('guests.index')->with('success', 'Tamu berhasil ditambahkan.');
    }

    public function edit(Guest $guest)
    {
        return view('admin.guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:guests,email,' . $guest->id,
            'nomor_hp' => 'required',
            'alamat' => 'required',
            'foto_identitas' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_identitas')) {
            // hapus file lama jika ada
            if ($guest->foto_identitas) {
                Storage::disk('public')->delete($guest->foto_identitas);
            }
            $validated['foto_identitas'] = $request->file('foto_identitas')->store('identitas', 'public');
        }

        $guest->update($validated);
        return redirect()->route('admin.guests.index')->with('success', 'Data tamu diperbarui.');
    }

    public function destroy(Guest $guest)
    {
        if ($guest->foto_identitas) {
            Storage::disk('public')->delete($guest->foto_identitas);
        }
        $guest->delete();
        return redirect()->route('guests.index')->with('success', 'Data tamu dihapus.');
    }
}
