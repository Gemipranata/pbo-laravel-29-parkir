@extends('layouts.app')
@section('title', 'Area Parkir')
@section('heading', 'Manajemen Area Parkir')
@section('content')
<div class="card card-parkir p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Kelola kapasitas dan status area parkir.</p>
        <a href="{{ route('area.create') }}" class="btn btn-primary-parkir"><i class="bi bi-plus-lg"></i> Tambah Area</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th>Nama Area</th><th>Tipe Kendaraan</th><th>Kapasitas</th><th>Terisi</th><th>Slot Tersedia</th><th>Okupansi</th><th>Status</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            @forelse($areas as $a)
                <tr>
                    <td><strong>{{ $a->name }}</strong><br><small class="text-muted">{{ $a->description }}</small></td>
                    <td>{{ $a->vehicle_type === 'semua' ? 'Semua' : ucfirst($a->vehicle_type) }}</td>
                    <td>{{ $a->capacity }}</td>
                    <td>{{ $a->occupied }}</td>
                    <td>{{ $a->availableSlots() }}</td>
                    <td style="min-width:120px">
                        <div class="progress progress-parkir">
                            <div class="progress-bar {{ $a->occupancyPercentage() >= 80 ? 'bg-warning' : '' }}" style="background:var(--hijau);width:{{ $a->occupancyPercentage() }}%"></div>
                        </div>
                        <small>{{ $a->occupancyPercentage() }}%</small>
                    </td>
                    <td>
                        @if($a->status === 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('area.edit', $a) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('area.destroy', $a) }}" class="d-inline" onsubmit="return confirm('Hapus area ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada area parkir.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
