@extends('layouts.app')
@section('title', 'Edit Kendaraan')
@section('heading', 'Edit Kendaraan')
@section('content')
<div class="card card-parkir p-4" style="max-width:640px">
    <form method="POST" action="{{ route('vehicles.update', $vehicle) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nomor Polisi <span class="text-danger">*</span></label>
            <input type="text" name="plate_number" class="form-control text-uppercase" value="{{ old('plate_number', $vehicle->plate_number) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jenis Kendaraan <span class="text-danger">*</span></label>
            <select name="vehicle_type" class="form-select" required>
                <option value="motor" {{ old('vehicle_type', $vehicle->vehicle_type)==='motor'?'selected':'' }}>Motor</option>
                <option value="mobil" {{ old('vehicle_type', $vehicle->vehicle_type)==='mobil'?'selected':'' }}>Mobil</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
            <input type="text" name="owner_name" class="form-control" value="{{ old('owner_name', $vehicle->owner_name) }}" required>
        </div>
        <button class="btn btn-primary-parkir"><i class="bi bi-save"></i> Simpan Perubahan</button>
        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div>
@endsection
