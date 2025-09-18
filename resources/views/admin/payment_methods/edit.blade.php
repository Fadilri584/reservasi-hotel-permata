@extends('admin.layouts.app')

@section('title', 'Edit Metode Pembayaran')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-6
            bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500">

    <form action="{{ route('payment-methods.update', $paymentMethod->id) }}" method="POST" 
          class="space-y-6 max-w-xl w-full
                 bg-white border border-gray-200 rounded-2xl p-6 shadow-xl
                 dark:bg-[#112240] dark:border-yellow-500/30 transition">
        @csrf
        @method('PUT')

        <h1 class="text-2xl font-bold mb-6 text-center
                   text-blue-600 dark:text-yellow-400">
            Edit Metode Pembayaran
        </h1>

        <div>
            <label for="name" class="block mb-2 font-semibold
                                    text-gray-700 dark:text-yellow-400">
                Nama Metode
            </label>
            <input 
                type="text" 
                name="name" 
                id="name" 
                value="{{ old('name', $paymentMethod->name) }}"
                class="w-full p-2 border rounded-md 
                       border-gray-300 bg-white text-gray-900
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       dark:border-yellow-500/40 dark:bg-[#0a192f] dark:text-white
                       dark:focus:ring-yellow-400 transition"
                required
            >
            @error('name')
                <p class="text-red-500 dark:text-red-300 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-center space-x-4">
            <button type="submit" 
                    class="px-5 py-2 rounded font-semibold shadow
                           bg-blue-500 text-white hover:bg-blue-600
                           dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400
                           transition">
                Update
            </button>
            <a href="{{ route('payment-methods.index') }}" 
               class="underline text-gray-600 hover:text-gray-900
                      dark:text-yellow-400 dark:hover:text-yellow-300 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
