<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\RoomType;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::with('roomTypes')->latest()->get();
        return view('admin.facilities.index', compact('facilities'));
    }

    public function create()
    {
        $roomTypes = RoomType::orderBy('name')->get(); // Ambil semua tipe kamar
        return view('admin.facilities.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        // 1. Validasi diperbarui
        $request->validate([
            'name' => 'required|string|max:100|unique:facilities,name',
            'icon_svg' => 'nullable|string', // Diubah dari 'icon' dan jadi 'nullable' (tidak wajib)
            'room_type_ids' => 'nullable|array',
            'room_type_ids.*' => 'exists:room_types,id', // Pastikan ID room type valid
        ]);

        // 2. Simpan data baru
        $facility = Facility::create([
            'name' => $request->name,
            'icon_svg' => $request->icon_svg, // Diubah dari 'icon'
        ]);

        // Lampirkan fasilitas ke tipe kamar yang dipilih
        $facility->roomTypes()->sync($request->input('room_type_ids', []));

        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility)
    {
        $roomTypes = RoomType::orderBy('name')->get();
        // Cukup kirim facility, data relasi akan diambil di view
        return view('admin.facilities.edit', compact('facility', 'roomTypes'));
    }

    public function update(Request $request, Facility $facility)
    {
        // 3. Validasi untuk update diperbarui
        $request->validate([
            'name' => 'required|string|max:100|unique:facilities,name,' . $facility->id,
            'icon_svg' => 'nullable|string',
            'room_type_ids' => 'nullable|array',
            'room_type_ids.*' => 'exists:room_types,id',
        ]);

        // 4. Update data
        $facility->update([
            'name' => $request->name,
            'icon_svg' => $request->icon_svg,
        ]);

        $facility->roomTypes()->sync($request->input('room_type_ids', []));

        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        $facility->roomTypes()->detach();
        $facility->delete();

        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}