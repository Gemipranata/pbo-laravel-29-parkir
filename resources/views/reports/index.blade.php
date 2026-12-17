@extends('layouts.app')
@section('title', 'Laporan Parkir')
@section('heading', 'Laporan Parkir')
@section('content')
<div class="card card-parkir p-4 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Periode</label>
            <select name="period" class="form-select" onchange="this.form.submit()">
                <option value="harian" {{ $period==='harian'?'selected':'' }}>Harian</option>
                <option value="mingguan" {{ $period==='mingguan'?'selected':'' }}>Mingguan</option>
                <option value="bulanan" {{ $period==='bulanan'?'selected':'' }}>Bulanan</option>
                <option value="custom" {{ $period==='custom'?'selected':'' }}>Rentang Tanggal</option>
            </select>
        </div>
        @if($period === 'custom')
        <div class="col-md-3">
            <label class="form-label">Dari</label>
            <input type="date" name="start" class="form-control" value="{{ $start->toDateString() }}">
        </div>
        <div class="col-md-3">
            <label class="form-label">Sampai</label>
            <input type="date" name="end" class="form-control" value="{{ $end->toDateString() }}">
        </div>
        @endif
        <div class="col-md-3">
            <label class="form-label">Cari Nomor Polisi</label>
            <input type="text" name="plate" class="form-control" placeholder="cth: B 1234" value="{{ $request->plate }}">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary-parkir w-100"><i class="bi bi-funnel"></i> Filter</button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card stat-card p-3"><small class="text-muted">Total Tiket</small><h4 class="mb-0">{{ $summary['total_tiket'] }}</h4></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card p-3"><small class="text-muted">Kendaraan Keluar</small><h4 class="mb-0">{{ $summary['total_kendaraan_keluar'] }}</h4></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card kuning p-3"><small class="text-muted">Sedang Parkir</small><h4 class="mb-0">{{ $summary['total_sedang_parkir'] }}</h4></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card p-3"><small class="text-muted">Total Pendapatan</small><h4 class="mb-0" style="font-size:1.2rem">Rp {{ number_format($summary['total_pendapatan'],0,',','.') }}</h4></div>
    </div>
</div>

<div class="card card-parkir p-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <p class="text-muted mb-0">
            Periode: <strong>{{ $start->format('d/m/Y') }}</strong> s/d <strong>{{ $end->format('d/m/Y') }}</strong>
        </p>
        <a href="{{ route('reports.print', request()->query()) }}" target="_blank" class="btn btn-outline-dark btn-sm no-print">
            <i class="bi bi-printer"></i> Cetak Laporan
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th>Tiket</th><th>Nomor Polisi</th><th>Pemilik</th><th>Area</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Biaya</th><th>Metode</th>
            </tr></thead>
            <tbody>
            @forelse($tickets as $t)
                <tr>
                    <td><code>{{ $t->ticket_code }}</code></td>
                    <td>{{ $t->vehicle->plate_number }}</td>
                    <td>{{ $t->vehicle->owner_name }}</td>
                    <td>{{ $t->parkingArea->name }}</td>
                    <td>{{ $t->check_in_at->format('d/m H:i') }}</td>
                    <td>{{ $t->check_out_at?->format('d/m H:i') ?? '-' }}</td>
                    <td>{{ $t->duration_minutes ? gmdate('H:i', $t->duration_minutes*60) : '-' }}</td>
                    <td>{{ $t->total_fee > 0 ? 'Rp '.number_format($t->total_fee,0,',','.') : '-' }}</td>
                    <td>{{ $t->payment?->methodLabel() ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data pada periode ini.</td></tr>
            @endforelse
            </tbody>
            @if($tickets->isNotEmpty())
            <tfoot>
                <tr class="fw-bold">
                    <td colspan="7" class="text-end">Total Pendapatan:</td>
                    <td>Rp {{ number_format($summary['total_pendapatan'],0,',','.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
