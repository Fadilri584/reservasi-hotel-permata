<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #INV{{ $booking->id }}</title>
    <style>
        @page {
            margin: 20mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
            background: linear-gradient(to bottom, #e0e7ff 0%, #fce7f3 100%);
            margin: 0;
            padding: 30px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        h1, h2, h3 {
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 15px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-left {
            color: #4f46e5;
        }
        .header-right {
            text-align: right;
            color: #374151;
        }
        .section {
            margin-bottom: 20px;
            color: #374151;
        }
        .section h3 {
            margin-bottom: 6px;
            color: #4f46e5;
        }
        .payment-info p, .section p {
            margin: 4px 0;
        }
        .status.approved { color: #16a34a; font-weight: bold; }
        .status.pending { color: #ca8a04; font-weight: bold; }
        .status.rejected { color: #dc2626; font-weight: bold; }
        .total {
            text-align: right;
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
            color: #4f46e5;
        }
        .footer {
            text-align: center;
            font-size: 10px;
            margin-top: 40px;
            color: #6b7280;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <h1>Hotel Permata</h1>
            <p>Jambi, Bangko</p>
        </div>
        <div class="header-right">
            <h2>INVOICE</h2>
            <p>#INV{{ $booking->id }}</p>
            <p>{{ now()->format('d M Y') }}</p>
        </div>
    </div>

    <div class="section">
        <h3>Data Tamu</h3>
        <p><strong>Nama:</strong> {{ optional($booking->guest)->nama ?? '-' }}</p>
        <p><strong>Email:</strong> {{ optional($booking->guest)->email ?? '-' }}</p>
        <p><strong>Nomor HP:</strong> {{ optional($booking->guest)->telepon ?? optional($booking->guest)->nomor_hp ?? '-' }}</p>
    </div>

    <div class="section">
        <h3>Detail Pemesanan</h3>
        <p><strong>Kamar:</strong> {{ optional($booking->room->roomType)->name ?? '-' }}</p>
        <p><strong>Harga/Malam:</strong> Rp {{ number_format(optional($booking->room->roomType)->price ?? 0, 0, ',', '.') }}</p>
        <p><strong>Check-in:</strong> {{ $booking->check_in }}</p>
        <p><strong>Check-out:</strong> {{ $booking->check_out }}</p>
        <p><strong>Total Malam:</strong> {{ \Carbon\Carbon::parse($booking->check_in)->diffInDays($booking->check_out) }} malam</p>
    </div>

    <div class="section payment-info">
        <h3>Pembayaran</h3>
        <p><strong>Metode Pembayaran:</strong> 
            {{ optional(optional($booking->paymentDetail)->method)->name ?? 'Transfer' }} - 
            {{ optional($booking->paymentDetail)->provider_name ?? '-' }}
        </p>
        <p><strong>Status:</strong>
            @if($booking->status === 'approved')
                <span class="status approved">Disetujui</span>
            @elseif($booking->status === 'pending')
                <span class="status pending">Menunggu</span>
            @else
                <span class="status rejected">Ditolak</span>
            @endif
        </p>
        <p><strong>Nomor Rekening / Akun:</strong> {{ optional($booking->paymentDetail)->account_number ?? '-' }}</p>
    </div>

    <div class="total">
        Total: Rp {{ number_format($booking->total_price, 0, ',', '.') }}
    </div>

    <div class="footer">
        Dicetak otomatis oleh sistem Hotel Permata. Terima kasih atas kepercayaan Anda.
    </div>
</body>
</html>
