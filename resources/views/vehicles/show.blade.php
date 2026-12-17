@extends('layouts.app')
@section('title', 'Detail Kendaraan')
@section('heading', 'Detail Kendaraan')
@section('content')
<div class="card card-parkir p-4 mb-4">
    <div class="row">
        <div class="col-md-6">
            <h4>{{ $vehicle->plate_number }}</h4>
            <p class="text-muted mb-1">{{ $vehicle->owner_name }}</p>
            <span class="badge {{ $vehicle->vehicle_type==='motor' ? 'bg-info text-dark' : 'bg-primary' }}">{{ $vehicle->typeLabel() }}</span>
            @if($vehicle->isParked())
                <span class="badge badge-status-parkir">Sedang Parkir</span>
            @else
                <span class="badge bg-secondary">Di Luar</span>
            @endif
        </div>
        <div class="col-md-6 text-md-end">
            <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>

<div class="card card-parkir p-4">
    <h6 class="mb-3"><i class="bi bi-clock-history"></i> Riwayat Tiket Parkir</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th>Kode Tiket</th><th>Area</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Biaya</th><th>Status</th>
            </tr></thead>
            <tbody>
            @forelse($vehicle->parkingTickets as $t)
                <tr>
                    <td><a href="{{ route('tickets.show', $t) }}"><code>{{ $t->ticket_code }}</code></a></td>
                    <td>{{ $t->parkingArea->name }}</td>
                    <td>{{ $t->check_in_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->check_out_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $t->duration_minutes ? gmdate('H:i', $t->duration_minutes*60) : '-' }}</td>
                    <td>{{ $t->total_fee > 0 ? 'Rp '.number_format($t->total_fee,0,',','.') : '-' }}</td>
                    <td>
                        @if($t->status === 'parkir')
                            <span class="badge badge-status-parkir">Parkir</span>
                        @else
                            <span class="badge badge-status-keluar">Keluar</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat parkir.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
