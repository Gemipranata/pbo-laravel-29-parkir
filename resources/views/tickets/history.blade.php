@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('heading', 'Riwayat Transaksi Parkir')
@section('content')
<div class="card card-parkir p-4">
    <form method="GET" class="d-flex gap-2 mb-3 flex-wrap">
        <input type="text" name="search" class="form-control" style="max-width:280px" placeholder="Cari kode tiket / nomor polisi..." value="{{ request('search') }}">
        <select name="status" class="form-select" style="max-width:160px">
            <option value="">Semua Status</option>
            <option value="parkir" {{ request('status')==='parkir'?'selected':'' }}>Parkir</option>
            <option value="keluar" {{ request('status')==='keluar'?'selected':'' }}>Keluar</option>
        </select>
        <button class="btn btn-primary-parkir"><i class="bi bi-search"></i> Cari</button>
        <a href="{{ route('tickets.history') }}" class="btn btn-outline-secondary">Reset</a>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th>Kode Tiket</th><th>Nomor Polisi</th><th>Area</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Biaya</th><th>Bayar</th><th>Status</th>
            </tr></thead>
            <tbody>
            @forelse($tickets as $t)
                <tr>
                    <td><a href="{{ route('tickets.show', $t) }}"><code>{{ $t->ticket_code }}</code></a></td>
                    <td>{{ $t->vehicle->plate_number }}</td>
                    <td>{{ $t->parkingArea->name }}</td>
                    <td>{{ $t->check_in_at->format('d/m H:i') }}</td>
                    <td>{{ $t->check_out_at?->format('d/m H:i') ?? '-' }}</td>
                    <td>{{ $t->duration_minutes ? gmdate('H:i', $t->duration_minutes*60) : '-' }}</td>
                    <td>{{ $t->total_fee > 0 ? 'Rp '.number_format($t->total_fee,0,',','.') : '-' }}</td>
                    <td>{{ $t->payment ? $t->payment->methodLabel() : '-' }}</td>
                    <td>
                        @if($t->status === 'parkir')
                            <span class="badge badge-status-parkir">Parkir</span>
                        @else
                            <span class="badge badge-status-keluar">Keluar</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada transaksi ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $tickets->links() }}</div>
</div>
@endsection
