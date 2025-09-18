<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // ==========================================================
    //  TAMPILKAN DAFTAR KAMAR + FILTER PENCARIAN
    // ==========================================================
    public function index(Request $request)
    {
        $query = Room::with('roomType');

        // Filter berdasarkan nomor kamar
        if ($request->filled('room_number')) {
            $query->where('room_number', 'like', '%' . $request->room_number . '%');
        }

        // Filter berdasarkan jenis kamar
        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }

        // Filter harga minimum (diambil dari relasi RoomType)
        if ($request->filled('min_price')) {
            $query->whereHas('roomType', function ($q) use ($request) {
                $q->where('price', '>=', $request->min_price);
            });
        }

        // Filter harga maksimum (diambil dari relasi RoomType)
        if ($request->filled('max_price')) {
            $query->whereHas('roomType', function ($q) use ($request) {
                $q->where('price', '<=', $request->max_price);
            });
        }

        // ✅ Filter berdasarkan status (available / booked / maintenance)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rooms = $query->latest()->paginate(10)->withQueryString(); // pake pagination + bawa filter
        $roomTypes = RoomType::all(); // untuk dropdown filter

        return view('admin.rooms.index', compact('rooms', 'roomTypes'))
            ->with('filters', $request->only(['room_number', 'room_type_id', 'min_price', 'max_price', 'status']));
    }

    // ==========================================================
    //  FORM TAMBAH KAMAR
    // ==========================================================
    public function create()
    {
        $roomTypes = RoomType::all();
        return view('admin.rooms.create', compact('roomTypes'));
    }

    // ==========================================================
    //  SIMPAN KAMAR BARU
    // ==========================================================
    public function store(Request $request)
    {
        $request->validate([
            'room_number'  => 'required|unique:rooms',
            'room_type_id' => 'required|exists:room_types,id',
            'status'       => 'required|in:available,booked,maintenance', // ✅ validasi status
        ]);

        Room::create($request->all());

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    // ==========================================================
    //  FORM EDIT KAMAR
    // ==========================================================
    public function edit($id)
    {
        $room = Room::findOrFail($id);
        $roomTypes = RoomType::all();
        return view('admin.rooms.edit', compact('room', 'roomTypes'));
    }

    // ==========================================================
    //  UPDATE DATA KAMAR
    // ==========================================================
    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $request->validate([
            'room_number'  => 'required|unique:rooms,room_number,' . $room->id,
            'room_type_id' => 'required|exists:room_types,id',
            'status'       => 'required|in:available,booked,maintenance', // ✅ validasi status
        ]);

        $room->update($request->all());

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    // ==========================================================
    //  HAPUS KAMAR
    // ==========================================================
    public function destroy($id)
    {
        Room::findOrFail($id)->delete();
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }
}
