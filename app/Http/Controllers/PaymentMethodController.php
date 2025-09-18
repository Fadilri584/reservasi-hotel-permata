<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Models\PaymentDetail;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $methods = PaymentMethod::all();
        $details = PaymentDetail::with('method')->get();

        return view('admin.payment_methods.index', compact('methods', 'details'));
    }

    public function create()
    {
        return view('admin.payment_methods.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        PaymentMethod::create(['name' => $request->name]);

        return redirect()->route('payment-methods.index')
                         ->with('success', 'Metode pembayaran berhasil ditambahkan!');
    }

    // EDIT: kirim $paymentMethod (nama variabel sama dengan blade)
    public function edit($id)
    {
        $paymentMethod = PaymentMethod::findOrFail($id);

        return view('admin.payment_methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);

        $paymentMethod = PaymentMethod::findOrFail($id);
        $paymentMethod->update(['name' => $request->name]);

        return redirect()->route('payment-methods.index')
                         ->with('success', 'Metode pembayaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $paymentMethod = PaymentMethod::findOrFail($id);
        $paymentMethod->delete();

        return redirect()->route('payment-methods.index')
                         ->with('success', 'Metode pembayaran berhasil dihapus!');
    }
}
