<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PaymentDetail;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['guest', 'room.roomType'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $guests = Guest::all();
        $rooms = Room::with('roomType')->get();
         $paymentDetail = PaymentDetail::with('method')->get(); // ambil relasi ke payment_metho
        return view('admin.bookings.create', compact('guests', 'rooms', 'paymentDetail'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'identitas' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            
        ]);

        if ($request->guest_option === 'new') {
            $request->validate([
                'nama' => 'required',
                'email' => 'required|email|unique:guests,email',
                'nomor_hp' => 'required',
                'alamat' => 'required',
                'foto_identitas' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $guest = new Guest();
            $guest->nama = $request->nama;
            $guest->email = $request->email;
            $guest->nomor_hp = $request->nomor_hp;
            $guest->alamat = $request->alamat;

            if ($request->hasFile('foto_identitas')) {
                $guest->foto_identitas = $request->file('foto_identitas')->store('identitas', 'public');
            }

            $guest->save();
            $guest_id = $guest->id;
        } else {
            $guest_id = $request->guest_id;
        }

        // Cek jika kamar sudah dibooking di rentang waktu yang sama
        $exists = Booking::where('room_id', $request->room_id)
            ->where(function ($q) use ($request) {
                $q->whereBetween('check_in', [$request->check_in, $request->check_out])
                  ->orWhereBetween('check_out', [$request->check_in, $request->check_out])
                  ->orWhere(function ($q2) use ($request) {
                      $q2->where('check_in', '<', $request->check_in)
                         ->where('check_out', '>', $request->check_out);
                  });
            })
            ->where('status', '!=', 'rejected')
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kamar sudah dibooking di tanggal tersebut.');
        }

        $room = Room::with('roomType')->findOrFail($request->room_id);
        $days = Carbon::parse($request->check_in)->diffInDays(Carbon::parse($request->check_out));
        $total_price = $days * $room->roomType->price;

        $booking = new Booking();
        $booking->guest_id = $guest_id;
        $booking->room_id = $request->room_id;
        $booking->check_in = $request->check_in;
        $booking->check_out = $request->check_out;
        $booking->payment_detail_id = $request->payment_detail_id;
        $booking->total_price = $total_price;
        $booking->status = 'pending';

        if ($request->hasFile('payment_proof')) {
            $booking->payment_proof = $request->file('payment_proof')->store('payments', 'public');
        }

        if ($request->hasFile('identitas')) {
            $booking->identitas = $request->file('identitas')->store('identitas_booking', 'public');
        }

        $booking->save();

        return redirect()->route('bookings.invoice', $booking->id)
                         ->with('success', 'Booking berhasil disimpan dan invoice berhasil dibuat.');
    }

    public function approve($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'approved';
        $booking->save();

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil disetujui!');
    }

    public function reject($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = 'rejected';
        $booking->save();

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil ditolak!');
    }

    public function edit(Booking $booking)
    {
        $rooms = Room::with('roomType')->get();
        $guests = Guest::all();
        return view('admin.bookings.edit', compact('booking', 'rooms', 'guests'));
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'room_id' => 'required',
            'status' => 'required|in:pending,approved,rejected',
             'payment_detail_id' => 'required|exists:payment_details,id',
        ]);

        $booking->update([
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'room_id' => $request->room_id,
            'status' => $request->status,
             'payment_detail_id' => $request->payment_detail_id,
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->payment_proof && Storage::disk('public')->exists($booking->payment_proof)) {
            Storage::disk('public')->delete($booking->payment_proof);
        }

        if ($booking->identitas && Storage::disk('public')->exists($booking->identitas)) {
            Storage::disk('public')->delete($booking->identitas);
        }

        $booking->delete();

        return redirect()->route('bookings.index')
                         ->with('success', 'Data booking berhasil dihapus.');
    }

    public function invoice(Booking $booking)
    {
         $booking->load('paymentDetail.method', 'guest', 'room.roomType');
        return view('admin.bookings.invoice', compact('booking'));
    }
    public function downloadInvoice(Booking $booking)
{
      $booking->load('paymentDetail.method', 'guest', 'room.roomType');
    $pdf = Pdf::loadView('admin.bookings.invoice-pdf', compact('booking'));
    return $pdf->download('invoice-booking-' . $booking->id . '.pdf');
}
}
