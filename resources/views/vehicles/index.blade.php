@extends('layouts.app')
@section('title', 'Data Kendaraan')
@section('heading', 'Manajemen Kendaraan')
@section('content')
<div class="card card-parkir p-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control" placeholder="Cari nomor polisi / pemilik..." value="{{ request('search') }}">
            <select name="type" class="form-select" style="max-width:140px">
                <option value="">Semua</option>
                <option value="motor" {{ request('type')==='motor'?'selected':'' }}>Motor</option>
                <option value="mobil" {{ request('type')==='mobil'?'selected':'' }}>Mobil</option>
            </select>
            <button class="btn btn-primary-parkir"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('vehicles.create') }}" class="btn btn-primary-parkir"><i class="bi bi-plus-lg"></i> Tambah Kendaraan</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead><tr>
                <th>Nomor Polisi</th><th>Jenis</th><th>Pemilik</th><th>Status</th><th>Aksi</th>
            </tr></thead>
            <tbody>
            @forelse($vehicles as $v)
                <tr>
                    <td><strong>{{ $v->plate_number }}</strong></td>
                    <td><span class="badge {{ $v->vehicle_type==='motor' ? 'bg-info text-dark' : 'bg-primary' }}">{{ $v->typeLabel() }}</span></td>
                    <td>{{ $v->owner_name }}</td>
                    <td>
                        @if($v->isParked())
                            <span class="badge badge-status-parkir">Sedang Parkir</span>
                        @else
                            <span class="badge bg-secondary">Di Luar</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ auth()->user()->isAdmin() ? route('vehicles.show', $v) : route('vehicles.view', $v) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('vehicles.edit', $v) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('vehicles.destroy', $v) }}" class="d-inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kendaraan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $vehicles->links() }}</div>
</div>
@endsection
