@extends('admin.layouts.app')

@section('content')
<div class="p-4 md:p-8 min-h-screen transition-colors duration-500 bg-gray-50 dark:bg-[#0a192f]">
    <!-- Wrapper -->
    <div class="rounded-[40px] p-6 md:p-10 shadow-xl border transition-colors duration-500 
                bg-white border-gray-200 dark:bg-[#112240] dark:border-[#FFD700]/20">
        
        <h1 class="text-3xl md:text-4xl font-extrabold mb-8 
                   text-blue-600 dark:text-[#FFD700]">
            📊 Dashboard Statistik Booking
        </h1>

        <!-- Statistik Cards -->
        <div class="grid gap-6 md:gap-8 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
            <div class="p-6 rounded-[30px] shadow-lg border transition-transform duration-300 hover:scale-105
                        bg-gray-100 border-gray-200 dark:bg-black/70 dark:border-[#FFD700]/30">
                <h2 class="text-gray-600 dark:text-gray-300 text-lg mb-2">Total Booking</h2>
                <p class="text-3xl md:text-4xl font-extrabold text-blue-600 dark:text-[#FFD700]">{{ $totalBookings }}</p>
            </div>
            <div class="p-6 rounded-[30px] shadow-lg border transition-transform duration-300 hover:scale-105
                        bg-gray-100 border-gray-200 dark:bg-black/70 dark:border-[#FFD700]/30">
                <h2 class="text-gray-600 dark:text-gray-300 text-lg mb-2">Booking Disetujui</h2>
                <p class="text-3xl md:text-4xl font-extrabold text-green-600 dark:text-green-400">{{ $approvedBookings }}</p>
            </div>
            <div class="p-6 rounded-[30px] shadow-lg border transition-transform duration-300 hover:scale-105
                        bg-gray-100 border-gray-200 dark:bg-black/70 dark:border-[#FFD700]/30">
                <h2 class="text-gray-600 dark:text-gray-300 text-lg mb-2">Booking Menunggu</h2>
                <p class="text-3xl md:text-4xl font-extrabold text-yellow-500 dark:text-yellow-400">{{ $pendingBookings }}</p>
            </div>
            <div class="p-6 rounded-[30px] shadow-lg border transition-transform duration-300 hover:scale-105
                        bg-gray-100 border-gray-200 dark:bg-black/70 dark:border-[#FFD700]/30">
                <h2 class="text-gray-600 dark:text-gray-300 text-lg mb-2">Booking Ditolak</h2>
                <p class="text-3xl md:text-4xl font-extrabold text-red-600 dark:text-red-500">{{ $rejectedBookings }}</p>
            </div>
            <div class="p-6 rounded-[30px] shadow-lg border transition-transform duration-300 hover:scale-105
                        bg-gray-100 border-gray-200 dark:bg-black/70 dark:border-[#FFD700]/30">
                <h2 class="text-gray-600 dark:text-gray-300 text-lg mb-2">Total Pendapatan</h2>
                <p class="text-3xl md:text-4xl font-extrabold text-blue-600 dark:text-[#FFD700]">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </p>
            </div>
            <div class="p-6 rounded-[30px] shadow-lg border transition-transform duration-300 hover:scale-105
                        bg-gray-100 border-gray-200 dark:bg-black/70 dark:border-[#FFD700]/30">
                <h2 class="text-gray-600 dark:text-gray-300 text-lg mb-2">Jumlah Tamu</h2>
                <p class="text-3xl md:text-4xl font-extrabold text-purple-600 dark:text-purple-400">{{ $totalGuests }}</p>
            </div>
        </div>

        <!-- Charts -->
        <div class="mt-12 grid gap-8 grid-cols-1 lg:grid-cols-2">
            <!-- Bar Chart -->
            <div class="p-6 rounded-[30px] shadow-lg border transition-colors duration-500
                        bg-white border-gray-200 dark:bg-black/80 dark:border-[#FFD700]/30">
                <h3 class="text-xl font-semibold mb-4 text-blue-600 dark:text-[#FFD700]">📅 Booking Per Bulan</h3>
                <canvas id="barChart" height="160"></canvas>
            </div>

            <!-- Donut Chart -->
            <div class="p-6 rounded-[30px] shadow-lg border transition-colors duration-500
                        bg-white border-gray-200 dark:bg-black/80 dark:border-[#FFD700]/30">
                <h3 class="text-xl font-semibold mb-4 text-blue-600 dark:text-[#FFD700]">📌 Status Booking</h3>
                <canvas id="donutChart" height="160"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function getChartColors() {
        return document.documentElement.classList.contains('dark')
            ? { text: '#FFD700', grid: '#444' }
            : { text: '#1e293b', grid: '#e5e7eb' };
    }

    function renderCharts() {
        const colors = getChartColors();

        // Bar Chart
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Jumlah Booking',
                    data: {!! json_encode($monthlyBookingsData) !!},
                    backgroundColor: document.documentElement.classList.contains('dark') ? '#FFD700' : '#3b82f6',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                scales: { 
                    y: { beginAtZero: true, ticks: { stepSize: 1, color: colors.text }, grid: { color: colors.grid } },
                    x: { ticks: { color: colors.text }, grid: { color: colors.grid } }
                },
                plugins: { legend: { labels: { color: colors.text } } }
            }
        });

        // Donut Chart
        new Chart(document.getElementById('donutChart'), {
            type: 'doughnut',
            data: {
                labels: ['Approved', 'Pending', 'Rejected'],
                datasets: [{
                    data: [{{ $approvedBookings }}, {{ $pendingBookings }}, {{ $rejectedBookings }}],
                    backgroundColor: ['#16a34a', '#FFD700', '#dc2626'],
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom', labels: { color: colors.text } } }
            }
        });
    }

    // Render awal
    renderCharts();

    // Re-render saat dark mode toggle
    document.addEventListener('alpine:init', () => {
        Alpine.effect(() => {
            renderCharts();
        });
    });
</script>
@endsection
