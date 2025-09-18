@extends('admin.layouts.app')

@section('title', 'Tambah Gambar Slider')

@section('content')
<div class="p-4 md:p-8 min-h-screen bg-gray-50 dark:bg-[#0a192f] transition-colors duration-500 flex items-center justify-center">
    <!-- Card Wrapper -->
    <div class="bg-white dark:bg-[#112240] rounded-[40px] md:rounded-[60px] shadow-xl border border-gray-200 dark:border-yellow-500/30 w-full max-w-2xl p-8 transition">
        <h1 class="text-3xl font-bold text-center mb-6 text-blue-600 dark:text-yellow-400">➕ Tambah Gambar Slider</h1>

        <form action="{{ route('hero-images.store') }}" 
              method="POST" 
              enctype="multipart/form-data" 
              class="space-y-6">
            @csrf

            <!-- Judul -->
            <div>
                <label class="block mb-1 font-semibold text-blue-600 dark:text-yellow-400">Judul (opsional)</label>
                <input type="text" 
                       name="title" 
                       class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-yellow-500/30 bg-gray-50 dark:bg-black/40 dark:text-yellow-400 focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-yellow-400">
            </div>

            <!-- Sub Judul -->
            <div>
                <label class="block mb-1 font-semibold text-blue-600 dark:text-yellow-400">Sub Judul (opsional)</label>
                <input type="text" 
                       name="subtitle" 
                       class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-yellow-500/30 bg-gray-50 dark:bg-black/40 dark:text-yellow-400 focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-yellow-400">
            </div>

            <!-- Gambar -->
            <div>
                <label class="block mb-1 font-semibold text-blue-600 dark:text-yellow-400">Gambar</label>
                <input type="file" 
                       name="image" 
                       accept=".png, .jpg, .jpeg" 
                       onchange="previewImage(event)" 
                       required
                       class="w-full px-4 py-2 rounded-xl border border-gray-300 dark:border-yellow-500/30 bg-gray-50 dark:bg-black/40 dark:text-yellow-400 focus:outline-none focus:ring-2 focus:ring-blue-400 dark:focus:ring-yellow-400">

                <!-- Preview -->
                <div class="mt-4">
                    <img id="preview" 
                         class="hidden max-h-64 rounded-xl shadow-md border border-gray-200 dark:border-yellow-500/30" 
                         alt="Preview Gambar">
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="flex justify-center">
                <button type="submit" 
                        class="px-6 py-2 font-semibold text-white bg-blue-500 rounded-full shadow-md hover:bg-blue-600 dark:bg-yellow-500 dark:text-black dark:hover:bg-yellow-400 transition transform hover:scale-105">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Script Preview Gambar -->
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function () {
        const output = document.getElementById('preview');
        output.src = reader.result;
        output.classList.remove('hidden');
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endsection
