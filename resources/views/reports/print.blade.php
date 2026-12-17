<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Parkir - Cetak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; font-size: 13px; }
        .header { border-bottom: 3px solid #14532d; padding-bottom: 12px; margin-bottom: 20px; }
        .header h3 { color: #14532d; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #14532d; color: #fff; padding: 8px; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #ddd; }
        .summary { margin-bottom: 16px; }
        .btn-print { margin-top: 20px; }
        @@media print { .btn-print { display: none; } }
    </style>
</head>
<body class="container py-4">
    <div class="header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-0">SISTEM MANAJEMEN PARKIR</h3>
            <small>Laporan Parkir Resmi</small>
        </div>
        <div class="text-end">
            <div>Periode: <strong>{{ $start->format('d/m/Y') }}</strong> s/d <strong>{{ $end->format('d/m/Y') }}</strong></div>
            <div>Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
            <div>Oleh: {{ auth()->user()->name }}</div>
        </div>
    </div>

    <div class="summary row text-center">
        <div class="col"><strong>Total Tiket</strong><br>{{ $summary['total_tiket'] }}</div>
        <div class="col"><strong>Kendaraan Keluar</strong><br>{{ $summary['total_kendaraan_keluar'] }}</div>
        <div class="col"><strong>Sedang Parkir</strong><br>{{ $summary['total_sedang_parkir'] }}</div>
        <div class="col"><strong>Total Pendapatan</strong><br>Rp {{ number_format($summary['total_pendapatan'],0,',','.') }}</div>
    </div>

    <table>
        <thead><tr>
            <th>Tiket</th><th>Nomor Polisi</th><th>Pemilik</th><th>Area</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Biaya</th><th>Metode</th>
        </tr></thead>
        <tbody>
        @forelse($tickets as $t)
            <tr>
                <td>{{ $t->ticket_code }}</td>
                <td>{{ $t->vehicle->plate_number }}</td>
                <td>{{ $t->vehicle->owner_name }}</td>
                <td>{{ $t->parkingArea->name }}</td>
                <td>{{ $t->check_in_at->format('d/m H:i') }}</td>
                <td>{{ $t->check_out_at?->format('d/m H:i') ?? '-' }}</td>
                <td>{{ $t->duration_minutes ? gmdate('H:i', $t->duration_minutes*60) : '-' }}</td>
                <td>Rp {{ number_format($t->total_fee,0,',','.') }}</td>
                <td>{{ $t->payment?->methodLabel() ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="text-end mt-3 fw-bold">
        Total Pendapatan: Rp {{ number_format($summary['total_pendapatan'],0,',','.') }}
    </div>

    <button class="btn btn-dark btn-print" onclick="window.print()">Cetak</button>
</body>
</html>
