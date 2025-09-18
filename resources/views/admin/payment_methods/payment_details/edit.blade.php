@extends('admin.layouts.app')

@section('title', 'Edit Detail Pembayaran')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 
            bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500">

    <form action="{{ route('payment-details.update', $detail->id) }}" method="POST" 
          class="w-full max-w-xl bg-white border border-gray-200 rounded-2xl p-6 shadow-xl space-y-6
                 dark:bg-[#112240] dark:border-yellow-500/30 transition">
        @csrf
        @method('PUT')

        <h1 class="text-2xl font-bold mb-6 text-blue-600 dark:text-yellow-400 text-center">
            Edit Detail Metode Pembayaran
        </h1>

        <div>
            <label for="payment_method_id" class="block mb-1 font-semibold text-blue-600 dark:text-yellow-400">
                Metode Pembayaran
            </label>
            <select name="payment_method_id" id="payment_method_id" required
                class="w-full border border-gray-300 dark:border-yellow-500/40 bg-white dark:bg-[#0a192f] 
                       text-gray-700 dark:text-gray-200 rounded-md px-3 py-2 focus:outline-none 
                       focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400">
                @foreach ($methods as $method)
                    <option value="{{ $method->id }}" {{ $detail->payment_method_id == $method->id ? 'selected' : '' }}
                            class="text-gray-700 dark:text-gray-200">
                        {{ $method->name }}
                    </option>
                @endforeach
            </select>
            @error('payment_method_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="provider_name" class="block mb-1 font-semibold text-blue-600 dark:text-yellow-400">
                Provider
            </label>
            <input type="text" name="provider_name" id="provider_name" 
                   value="{{ old('provider_name', $detail->provider_name) }}" required
                   class="w-full border border-gray-300 dark:border-yellow-500/40 bg-white dark:bg-[#0a192f] 
                          text-gray-700 dark:text-gray-200 rounded-md px-3 py-2 focus:outline-none 
                          focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400">
            @error('provider_name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="account_number" class="block mb-1 font-semibold text-blue-600 dark:text-yellow-400">
                No. Rekening / No. HP
            </label>
            <input type="text" name="account_number" id="account_number" 
                   value="{{ old('account_number', $detail->account_number) }}" required
                   class="w-full border border-gray-300 dark:border-yellow-500/40 bg-white dark:bg-[#0a192f] 
                          text-gray-700 dark:text-gray-200 rounded-md px-3 py-2 focus:outline-none 
                          focus:ring-2 focus:ring-blue-500 dark:focus:ring-yellow-400">
            @error('account_number')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-center space-x-4 pt-2">
            <button type="submit" 
                    class="bg-blue-500 text-white px-6 py-2 rounded-full shadow-md hover:bg-blue-600
                           dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400 transition duration-200">
                Update
            </button>
            <a href="{{ route('payment-details.index') }}" 
               class="text-blue-500/80 dark:text-yellow-400/80 hover:text-blue-600 dark:hover:text-yellow-300 underline">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
