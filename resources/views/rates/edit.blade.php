@extends('layouts.app')
@section('title', 'Edit Tarif')
@section('heading', 'Edit Tarif Parkir')
@section('content')
<div class="card card-parkir p-4" style="max-width:640px">
    <form method="POST" action="{{ route('tarif.update', $rate) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Jenis Kendaraan <span class="text-danger">*</span></label>
            <select name="vehicle_type" class="form-select" required>
                <option value="motor" {{ old('vehicle_type', $rate->vehicle_type)==='motor'?'selected':'' }}>Motor</option>
                <option value="mobil" {{ old('vehicle_type', $rate->vehicle_type)==='mobil'?'selected':'' }}>Mobil</option>
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Biaya Dasar (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="base_fee" class="form-control" min="0" step="100" value="{{ old('base_fee', $rate->base_fee) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tarif per Jam (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="per_hour_fee" class="form-control" min="0" step="100" value="{{ old('per_hour_fee', $rate->per_hour_fee) }}" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Batas Waktu (jam)</label>
                <input type="number" name="max_hours" class="form-control" min="1" value="{{ old('max_hours', $rate->max_hours) }}" placeholder="Kosongkan = tanpa batas">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tarif Lembur per Jam (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="overtime_fee" class="form-control" min="0" step="100" value="{{ old('overtime_fee', $rate->overtime_fee) }}" required>
            </div>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $rate->is_active) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Tarif aktif</label>
        </div>
        <button class="btn btn-primary-parkir"><i class="bi bi-save"></i> Simpan Perubahan</button>
        <a href="{{ route('tarif.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
