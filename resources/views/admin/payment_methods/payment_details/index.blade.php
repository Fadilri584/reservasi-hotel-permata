@extends('admin.layouts.app')

@section('title', 'Daftar Detail Pembayaran')

@section('content')
<div class="min-h-screen p-6 bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500 flex flex-col items-center">

    <div class="w-full max-w-6xl bg-white border border-gray-200 rounded-2xl p-6 shadow-xl
                dark:bg-[#112240] dark:border-yellow-500/30 transition">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-blue-600 dark:text-yellow-400">
                Daftar Detail Metode Pembayaran
            </h1>
            <a href="{{ route('payment-details.create') }}" 
               class="px-4 py-2 rounded font-semibold shadow transition
                      bg-blue-500 text-white hover:bg-blue-600
                      dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                + Tambah Detail
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded text-sm
                        bg-green-100 text-green-800 border border-green-300
                        dark:bg-green-700 dark:text-white dark:border-green-500">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full border text-sm">
                <thead class="bg-gray-100 text-blue-600 border-b
                             dark:bg-[#0a192f] dark:text-yellow-400 dark:border-yellow-500/40">
                    <tr>
                        <th class="px-4 py-3 border">No</th>
                        <th class="px-4 py-3 border">Metode</th>
                        <th class="px-4 py-3 border">Provider</th>
                        <th class="px-4 py-3 border">No. Rekening / HP</th>
                        <th class="px-4 py-3 border">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 dark:text-gray-200">
                    @forelse ($details as $index => $detail)
                        <tr class="hover:bg-gray-50 dark:hover:bg-yellow-500/10">
                            <td class="px-4 py-3 border text-center">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 border">{{ $detail->method->name ?? '-' }}</td>
                            <td class="px-4 py-3 border">{{ $detail->provider_name }}</td>
                            <td class="px-4 py-3 border">{{ $detail->account_number }}</td>
                            <td class="px-4 py-3 border space-x-2 text-center">
                                <a href="{{ route('payment-details.edit', $detail->id) }}" 
                                   class="px-2 py-1 rounded text-sm text-white bg-blue-500 hover:bg-blue-600
                                          dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400 transition">
                                   Edit
                                </a>
                                <form action="{{ route('payment-details.destroy', $detail->id) }}" method="POST" class="inline" 
                                      onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            class="px-2 py-1 rounded text-sm text-white bg-red-500 hover:bg-red-600 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                                Belum ada data detail metode pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
