@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen p-6 bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500">
    <div class="max-w-6xl mx-auto bg-white dark:bg-[#112240] p-6 rounded-2xl shadow-lg border border-gray-200 dark:border-yellow-500/30 text-gray-800 dark:text-white transition">
        <h2 class="text-2xl font-bold mb-4 text-center text-blue-600 dark:text-yellow-400">Daftar Admin</h2>

        <a href="{{ route('admins.create') }}" 
           class="bg-blue-500 dark:bg-yellow-500 dark:text-black text-white px-4 py-2 rounded mb-4 inline-block hover:bg-blue-600 dark:hover:bg-yellow-400 transition transform hover:scale-105">
            ➕ Tambah Admin
        </a>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 dark:bg-green-700 dark:text-white px-4 py-2 rounded mb-4 transition">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto rounded-lg shadow-inner">
            <table class="min-w-full text-left border border-gray-200 dark:border-yellow-500/20 transition">
                <thead class="bg-blue-100 dark:bg-yellow-500/20 text-blue-700 dark:text-yellow-400">
                    <tr>
                        <th class="px-4 py-2 border">No</th>
                        <th class="px-4 py-2 border">Nama</th>
                        <th class="px-4 py-2 border">Email</th>
                        <th class="px-4 py-2 border">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-yellow-500/20 transition">
                    @forelse($admins as $admin)
                        <tr class="hover:bg-blue-50 dark:hover:bg-yellow-500/10 transition">
                            <td class="px-4 py-2 border">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2 border">{{ $admin->name }}</td>
                            <td class="px-4 py-2 border">{{ $admin->email }}</td>
                            <td class="px-4 py-2 border space-x-2">
                                <a href="{{ route('admins.edit', $admin->id) }}" class="text-blue-600 dark:text-yellow-400 hover:text-blue-800 dark:hover:text-yellow-300">✏️ Edit</a>
                                <form action="{{ route('admins.destroy', $admin->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-400">🗑 Hapus</button>
                                </form>
                                <a href="{{ route('admin.profile') }}" class="text-blue-600 dark:text-yellow-400 hover:text-blue-800 dark:hover:text-yellow-300 ml-2">👤 Profil</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-gray-400 dark:text-gray-300">Belum ada admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
