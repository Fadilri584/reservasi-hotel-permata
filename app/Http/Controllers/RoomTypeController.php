<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Models\RoomTypePhoto;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomTypeController extends Controller
{
    // ==========================================================
    //  TAMPILKAN SEMUA ROOM TYPE + FILTER PENCARIAN
    // ==========================================================
    public function index(Request $request)
    {
        $query = RoomType::with(['photos', 'facilities']);

        // Filter berdasarkan nama
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Filter harga minimum
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // Filter harga maksimum
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter kapasitas minimal
        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        // Ambil data dengan pagination
        $roomTypes = $query->latest()->paginate(6);

        return view('admin.room_types.index', compact('roomTypes'))
            ->with('filters', $request->only(['name', 'min_price', 'max_price', 'capacity']));
    }

    // ==========================================================
    //  FORM TAMBAH
    // ==========================================================
    public function create()
    {
        $facilities = Facility::orderBy('name')->get();
        return view('admin.room_types.create', compact('facilities'));
    }

    // ==========================================================
    //  SIMPAN DATA BARU
    // ==========================================================
    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:255|unique:room_types,name',
            'description'        => 'nullable|string',
            'price'              => 'required|numeric|min:0',
            'capacity'           => 'required|integer|min:1',
            'rating'             => 'nullable|integer|min:1|max:5',
            'is_popular'         => 'nullable',
            'includes_breakfast' => 'nullable',
            'facilities'         => 'nullable|array',
            'facilities.*'       => 'exists:facilities,id',
            'photos'             => 'required|array',
            'photos.*'           => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        
        $roomType = RoomType::create([
            'name'               => $request->input('name'),
            'description'        => $request->input('description'),
            'price'              => $request->input('price'),
            'capacity'           => $request->input('capacity'),
            'rating'             => $request->input('rating'),
            'is_popular'         => $request->has('is_popular'),
            'includes_breakfast' => $request->has('includes_breakfast'),
        ]);

        $roomType->facilities()->sync($request->input('facilities', []));

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('room_photos', 'public');
                $roomType->photos()->create(['photo_path' => $path]);
            }
        }

        return redirect()->route('room-types.index')->with('success', 'Jenis kamar berhasil disimpan.');
    }

    // ==========================================================
    //  FORM EDIT
    // ==========================================================
    public function edit(RoomType $roomType)
    {
        $facilities = Facility::orderBy('name')->get();
        $roomType->load(['photos', 'facilities']);
        return view('admin.room_types.edit', compact('roomType', 'facilities'));
    }

    // ==========================================================
    //  UPDATE DATA
    // ==========================================================
    public function update(Request $request, RoomType $roomType)
    {
        $request->validate([
            'name'               => 'required|string|max:255|unique:room_types,name,' . $roomType->id,
            'description'        => 'nullable|string',
            'price'              => 'required|numeric|min:0',
            'capacity'           => 'required|integer|min:1',
            'rating'             => 'nullable|integer|min:1|max:5',
            'is_popular'         => 'nullable',
            'includes_breakfast' => 'nullable',
            'facilities'         => 'nullable|array',
            'facilities.*'       => 'exists:facilities,id',
            'photos.*'           => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $roomType->update($request->except('facilities', 'photos'));
        
        $roomType->facilities()->sync($request->input('facilities', []));
        
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('room_photos', 'public');
                $roomType->photos()->create(['photo_path' => $path]);
            }
        }

        return redirect()->route('room-types.index')->with('success', 'Data berhasil diupdate.');
    }

    // ==========================================================
    //  HAPUS ROOM TYPE + FOTO
    // ==========================================================
    public function destroy(RoomType $roomType)
    {
        foreach ($roomType->photos as $photo) {
            Storage::disk('public')->delete($photo->photo_path);
        }
        $roomType->facilities()->detach();
        $roomType->photos()->delete();
        $roomType->delete();
        return back()->with('success', 'Data berhasil dihapus.');
    }

    // ==========================================================
    //  HAPUS FOTO SATUAN
    // ==========================================================
    public function destroyPhoto(RoomTypePhoto $photo)
    {
        Storage::disk('public')->delete($photo->photo_path);
        $photo->delete();
        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
