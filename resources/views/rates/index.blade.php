@extends('layouts.app')
@section('title', 'Tarif Parkir')
@section('heading', 'Manajemen Tarif Parkir')
@section('content')
<div class="card card-parkir p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="text-muted mb-0">Atur biaya dasar, tarif per jam, dan tarif keterlambatan.</p>
        <a href="{{ route('tarif.create') }}" class="btn btn-primary-parkir"><i class="bi bi-plus-lg"></i> Tambah Tarif</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th>Jenis Kendaraan</th><th>Biaya Dasar</th><th>Per Jam</th><th>Batas Waktu</th><th>Tarif Lembur/Jam</th><th>Status</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            @forelse($rates as $r)
                <tr>
                    <td><strong>{{ $r->vehicle_type === 'motor' ? 'Motor' : 'Mobil' }}</strong></td>
                    <td>Rp {{ number_format($r->base_fee, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($r->per_hour_fee, 0, ',', '.') }}</td>
                    <td>{{ $r->max_hours ? $r->max_hours.' jam' : 'Tanpa batas' }}</td>
                    <td>Rp {{ number_format($r->overtime_fee, 0, ',', '.') }}</td>
                    <td>
                        @if($r->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('tarif.edit', $r) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('tarif.destroy', $r) }}" class="d-inline" onsubmit="return confirm('Hapus tarif ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada tarif. Tambahkan tarif untuk motor dan mobil.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
