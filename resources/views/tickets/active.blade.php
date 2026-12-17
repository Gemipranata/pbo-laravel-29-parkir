@extends('layouts.app')
@section('title', 'Kendaraan Sedang Parkir')
@section('heading', 'Kendaraan Sedang Parkir')
@section('content')

@if($warnings->isNotEmpty())
<div class="alert alert-warning alert-custom mb-3">
    <i class="bi bi-exclamation-triangle-fill"></i>
    @foreach($warnings as $w)
        Area <strong>{{ $w->name }}</strong> hampir penuh ({{ $w->occupancyPercentage() }}%).
    @endforeach
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">{{ $tickets->count() }} kendaraan sedang berada di area parkir.</p>
    <a href="{{ route('tickets.create') }}" class="btn btn-primary-parkir"><i class="bi bi-box-arrow-in-down"></i> Catat Kendaraan Masuk</a>
</div>

<div class="card card-parkir p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th>Kode Tiket</th><th>Nomor Polisi</th><th>Pemilik</th><th>Jenis</th><th>Area</th><th>Waktu Masuk</th><th>Durasi</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            @forelse($tickets as $t)
                <tr>
                    <td><code>{{ $t->ticket_code }}</code></td>
                    <td><strong>{{ $t->vehicle->plate_number }}</strong></td>
                    <td>{{ $t->vehicle->owner_name }}</td>
                    <td>{{ $t->vehicle->typeLabel() }}</td>
                    <td>{{ $t->parkingArea->name }}</td>
                    <td>{{ $t->check_in_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->check_in_at->diffForHumans(null, true) }}</td>
                    <td>
                        <a href="{{ route('tickets.show', $t) }}" class="btn btn-sm btn-success"><i class="bi bi-box-arrow-up-right"></i> Proses Keluar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada kendaraan yang sedang parkir.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
