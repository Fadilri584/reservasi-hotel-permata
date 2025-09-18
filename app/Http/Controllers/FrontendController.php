<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\PaymentDetail;
use Illuminate\Support\Facades\Storage;
use App\Models\Room;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Gallery;




class FrontendController extends Controller
{
    // Halaman Beranda
    public function home()
    {
        $roomTypes = RoomType::with(['photos', 'facilities'])->get(); // untuk section kamar
    // Kalau fasilitas nanti juga mau dinamis, tinggal tambahin model Facility

    return view('frontend.home', compact('roomTypes'));
    }

    // Halaman Daftar Kamar (ambil dari RoomType)
    public function kamar()
    {
        $roomTypes = RoomType::with(['photos', 'facilities'])->get();
        return view('frontend.kamar', compact('roomTypes'));
    }

    // Halaman Fasilitas Hotel
    public function fasilitas()
    {
        return view('frontend.fasilitas');
    }

    // Form Booking dari user
    public function booking()
    {
        $roomTypes = RoomType::with('photos')->get();
        $paymentDetail = PaymentDetail::with('method')->get();
        return view('frontend.booking', compact('roomTypes', 'paymentDetail'));
    }

    // Simpan booking dari frontend
   public function storeBooking(Request $request)
{
    // Validasi hanya untuk tamu baru
    $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:guests,email',
        'nomor_hp' => 'required',
        'alamat' => 'required',
        'foto_identitas' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        'room_type_id' => 'required|exists:room_types,id',
        'check_in' => 'required|date',
        'check_out' => 'required|date|after:check_in',
        'payment_detail_id' => 'required|exists:payment_details,id',
        'payment_proof' => 'required|image|mimes:jpeg,jpg,png|max:2048',
    ]);

    // Simpan file foto identitas tamu baru
    $identitasPath = $request->file('foto_identitas')->store('identitas', 'public');

    // Buat data tamu baru
    $guest = Guest::create([
        'nama' => $request->nama,
        'email' => $request->email,
        'nomor_hp' => $request->nomor_hp,
        'alamat' => $request->alamat,
        'foto_identitas' => $identitasPath
    ]);

    $guest_id = $guest->id;

    // Cari kamar tersedia sesuai room_type_id dan tanggal booking
    $room = Room::where('room_type_id', $request->room_type_id)
        ->whereDoesntHave('bookings', function ($q) use ($request) {
            $q->where(function ($query) use ($request) {
                $query->whereBetween('check_in', [$request->check_in, $request->check_out])
                      ->orWhereBetween('check_out', [$request->check_in, $request->check_out])
                      ->orWhere(function ($query2) use ($request) {
                          $query2->where('check_in', '<', $request->check_in)
                                 ->where('check_out', '>', $request->check_out);
                      });
            })->where('status', '!=', 'rejected');
        })->first();

    if (!$room) {
        return back()->with('error', 'Maaf, kamar tipe ini sudah penuh pada tanggal yang dipilih.');
    }

    // Hitung total harga
    $days = Carbon::parse($request->check_in)->diffInDays(Carbon::parse($request->check_out));
    $price = $room->roomType->price;
    $total_price = $days * $price;

    // Upload bukti pembayaran
    $buktiPath = $request->file('payment_proof')->store('bukti', 'public');

    // Simpan booking
   // Simpan booking
$booking = Booking::create([
    'guest_id' => $guest_id,
    'room_id' => $room->id,
    'check_in' => $request->check_in,
    'check_out' => $request->check_out,
    'payment_detail_id' => $request->payment_detail_id,
    'payment_proof' => $buktiPath,
    'total_price' => $total_price,
    'status' => 'pending',
]);

return redirect()->route('frontend.invoice', $booking->id)
                 ->with('success', 'Booking berhasil! Berikut invoice Anda.');

}

 public function kontak()
    {
        return view('frontend.kontak');
    }

    // Method untuk proses kirim pesan kontak
    public function kirimKontak(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|max:255',
            'subjek' => 'required|string|max:255',
            'pesan'  => 'required|string',
        ]);

        Mail::raw("Pesan dari: {$validated['nama']} <{$validated['email']}>\n\nSubjek: {$validated['subjek']}\n\nPesan:\n{$validated['pesan']}", function ($message) use ($validated) {
            $message->to('fadilakbar112019@gmail.com')
                    ->subject('Pesan Kontak dari Website: ' . $validated['subjek'])
                    ->replyTo($validated['email'], $validated['nama']);
        });

        return back()->with('success', 'Pesan Anda telah terkirim. Terima kasih!');
    }
    public function invoice(Booking $booking)
    {
    $booking->load('paymentDetail.method', 'guest', 'room.roomType');
    return view('frontend.invoice', compact('booking'));
}
public function invoicePdf($id)
{
    $booking = Booking::findOrFail($id);

    $pdf = Pdf::loadView('frontend.invoice-pdf', compact('booking'));
    return $pdf->download('invoice-'.$booking->id.'.pdf');
}


public function galeri()
{
    $galleries = Gallery::latest()->get();
    return view('frontend.galeri', compact('galleries'));
}


}
