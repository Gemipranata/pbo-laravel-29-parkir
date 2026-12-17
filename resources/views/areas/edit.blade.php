@extends('layouts.app')
@section('title', 'Edit Area Parkir')
@section('heading', 'Edit Area Parkir')
@section('content')
<div class="card card-parkir p-4" style="max-width:640px">
    <form method="POST" action="{{ route('area.update', $area) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama Area <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $area->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <input type="text" name="description" class="form-control" value="{{ old('description', $area->description) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Tipe Kendaraan <span class="text-danger">*</span></label>
            <select name="vehicle_type" class="form-select" required>
                <option value="semua" {{ old('vehicle_type', $area->vehicle_type)==='semua'?'selected':'' }}>Semua jenis</option>
                <option value="motor" {{ old('vehicle_type', $area->vehicle_type)==='motor'?'selected':'' }}>Motor saja</option>
                <option value="mobil" {{ old('vehicle_type', $area->vehicle_type)==='mobil'?'selected':'' }}>Mobil saja</option>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Kapasitas (slot) <span class="text-danger">*</span></label>
                <input type="number" name="capacity" class="form-control" min="{{ $area->occupiedSlots() }}" value="{{ old('capacity', $area->capacity) }}" required>
                <small class="text-muted">Minimal {{ $area->occupiedSlots() }} (sedang terisi)</small>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select" required>
                    <option value="aktif" {{ old('status', $area->status)==='aktif'?'selected':'' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status', $area->status)==='nonaktif'?'selected':'' }}>Nonaktif</option>
                </select>
            </div>
        </div>
        <button class="btn btn-primary-parkir"><i class="bi bi-save"></i> Simpan Perubahan</button>
        <a href="{{ route('area.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
