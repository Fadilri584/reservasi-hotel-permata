@extends('admin.layouts.app')

@section('title', 'Metode Pembayaran')

@section('content')
<div class="min-h-screen flex items-start justify-center py-12 px-6 bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500">

    <div class="w-full max-w-6xl bg-white dark:bg-[#112240] backdrop-blur-md border 
                border-gray-200 dark:border-yellow-500/30 rounded-2xl p-6 shadow-xl transition">

        {{-- Tabs --}}
        <div class="mb-4 border-b border-gray-300 dark:border-yellow-500/40">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="tabs" role="tablist">
                <li class="mr-2">
                    <a href="#methods-tab" 
                       class="inline-block p-4 border-b-2 rounded-t-lg text-blue-600 border-blue-600 
                              dark:text-yellow-400 dark:border-yellow-400"
                       data-tab="methods">
                       Metode
                    </a>
                </li>
                <li class="mr-2">
                    <a href="#details-tab" 
                       class="inline-block p-4 border-b-2 rounded-t-lg text-gray-500 border-transparent 
                              hover:text-blue-600 hover:border-blue-600
                              dark:text-gray-400 dark:hover:text-yellow-400 dark:hover:border-yellow-400"
                       data-tab="details">
                       Detail Metode
                    </a>
                </li>
            </ul>
        </div>

        {{-- Tab: Metode Pembayaran --}}
        <div id="methods-tab" class="tab-content">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-blue-600 dark:text-yellow-400">Daftar Metode Pembayaran</h2>
                <a href="{{ route('payment-methods.create') }}" 
                   class="px-4 py-2 rounded font-semibold transition
                          bg-blue-500 text-white hover:bg-blue-600
                          dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                    + Tambah Metode
                </a>
            </div>

            @if (session('success'))
                <div class="mb-4 p-3 rounded text-sm
                            bg-green-100 text-green-800 border border-green-300
                            dark:bg-green-700 dark:text-white dark:border-green-500">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full border text-sm">
                    <thead class="bg-gray-100 text-blue-600 border-b 
                                 dark:bg-[#0a192f] dark:text-yellow-400 dark:border-yellow-500/40">
                        <tr>
                            <th class="px-4 py-2 border">No</th>
                            <th class="px-4 py-2 border">Nama Metode</th>
                            <th class="px-4 py-2 border text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 dark:text-gray-200">
                        @forelse ($methods as $index => $method)
                            <tr class="hover:bg-gray-50 dark:hover:bg-yellow-500/10">
                                <td class="px-4 py-2 border text-center">{{ $index + 1 }}</td>
                                <td class="px-4 py-2 border">{{ $method->name }}</td>
                                <td class="px-4 py-2 border text-center space-x-1">
                                    <a href="{{ route('payment-methods.edit', $method) }}" 
                                       class="px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600 transition
                                              dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                                       Edit
                                    </a>
                                    <form action="{{ route('payment-methods.destroy', $method) }}" method="POST" class="inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-center text-gray-500 dark:text-gray-400">
                                    Belum ada metode pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tab: Detail Metode Pembayaran --}}
        <div id="details-tab" class="tab-content hidden">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-blue-600 dark:text-yellow-400">Daftar Detail Metode Pembayaran</h2>
                <a href="{{ route('payment-details.create') }}" 
                   class="px-4 py-2 rounded font-semibold transition
                          bg-blue-500 text-white hover:bg-blue-600
                          dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                   + Tambah Detail
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full border text-sm">
                    <thead class="bg-gray-100 text-blue-600 border-b 
                                 dark:bg-[#0a192f] dark:text-yellow-400 dark:border-yellow-500/40">
                        <tr>
                            <th class="px-4 py-2 border">No</th>
                            <th class="px-4 py-2 border">Metode</th>
                            <th class="px-4 py-2 border">Provider</th>
                            <th class="px-4 py-2 border">No. Rekening / No Hp</th>
                            <th class="px-4 py-2 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 dark:text-gray-200">
                        @forelse ($details as $index => $detail)
                            <tr class="hover:bg-gray-50 dark:hover:bg-yellow-500/10">
                                <td class="px-4 py-2 border text-center">{{ $index + 1 }}</td>
                                <td class="px-4 py-2 border">{{ $detail->method->name ?? '-' }}</td>
                                <td class="px-4 py-2 border">{{ $detail->provider_name }}</td>
                                <td class="px-4 py-2 border">{{ $detail->account_number }}</td>
                                <td class="px-4 py-2 border space-x-1 text-center">
                                    <a href="{{ route('payment-details.edit', $detail->id) }}" 
                                       class="px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600 transition
                                              dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400">
                                       Edit
                                    </a>
                                    <form action="{{ route('payment-details.destroy', $detail->id) }}" method="POST" class="inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-2 text-center text-gray-500 dark:text-gray-400">
                                    Belum ada data detail metode pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Tab Switch Script --}}
<script>
    document.querySelectorAll('[data-tab]').forEach(tabBtn => {
        tabBtn.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
            document.querySelectorAll('[data-tab]').forEach(btn => {
                btn.classList.remove('text-blue-600','border-blue-600','dark:text-yellow-400','dark:border-yellow-400');
                btn.classList.add('text-gray-500','dark:text-gray-400','border-transparent');
            });

            const tabId = this.getAttribute('data-tab') + '-tab';
            document.getElementById(tabId).classList.remove('hidden');
            this.classList.add('text-blue-600','border-blue-600','dark:text-yellow-400','dark:border-yellow-400');
            this.classList.remove('text-gray-500','dark:text-gray-400','border-transparent');
        });
    });
</script>
@endsection
