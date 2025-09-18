<?php

namespace App\Http\Controllers;

use App\Models\PaymentDetail;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentDetailController extends Controller
{
    public function index()
    {
        $details = PaymentDetail::with('method')->get();
        return view('admin.payment_methods.payment_details.index', compact('details'));
    }

    public function create()
    {
        $methods = PaymentMethod::all();
        return view('admin.payment_methods.payment_details.create', compact('methods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
            'provider_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
        ]);

        PaymentDetail::create([
            'payment_method_id' => $request->payment_method_id,
            'provider_name' => $request->provider_name,
            'account_number' => $request->account_number,
        ]);

        return redirect()->route('payment-details.index')->with('success', 'Detail metode berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $detail = PaymentDetail::findOrFail($id);
        $methods = PaymentMethod::all();
        return view('admin.payment_methods.payment_details.edit', compact('detail', 'methods'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'payment_method_id' => 'required|exists:payment_methods,id',
            'provider_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
        ]);

        $detail = PaymentDetail::findOrFail($id);
        $detail->update([
            'payment_method_id' => $request->payment_method_id,
            'provider_name' => $request->provider_name,
            'account_number' => $request->account_number,
        ]);

        return redirect()->route('payment-details.index')->with('success', 'Detail metode berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $detail = PaymentDetail::findOrFail($id);
        $detail->delete();

        return redirect()->route('payment-details.index')->with('success', 'Detail metode berhasil dihapus!');
    }
}
