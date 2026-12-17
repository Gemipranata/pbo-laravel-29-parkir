@extends('layouts.app')
@section('title', 'Catat Kendaraan Masuk')
@section('heading', 'Catat Kendaraan Masuk')
@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card card-parkir p-4">
            <form method="POST" action="{{ route('tickets.store') }}" id="checkinForm">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nomor Polisi <span class="text-danger">*</span></label>
                    <input type="text" name="plate_number" id="plate_number" class="form-control text-uppercase"
                           list="vehicleList" placeholder="Ketik nomor polisi terdaftar" value="{{ old('plate_number') }}" required>
                    <datalist id="vehicleList">
                        @foreach($vehicles as $v)
                            <option value="{{ $v->plate_number }}">{{ $v->owner_name }} ({{ $v->typeLabel() }})</option>
                        @endforeach
                    </datalist>
                    <small class="text-muted">Kendaraan harus sudah terdaftar. <a href="{{ route('vehicles.create') }}">Daftarkan kendaraan baru</a>.</small>
                </div>
                <div class="mb-4">
                    <label class="form-label">Area Parkir</label>
                    <select name="parking_area_id" id="parking_area_id" class="form-select">
                        <option value="">-- Deteksi otomatis (slot terbanyak) --</option>
                        @foreach($areas as $a)
                            <option value="{{ $a->id }}" {{ old('parking_area_id') == $a->id ? 'selected' : '' }}>
                                {{ $a->name }} — sisa {{ $a->availableSlots() }} slot ({{ $a->vehicle_type === 'semua' ? 'Semua' : ucfirst($a->vehicle_type) }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Area difilter otomatis mengikuti jenis kendaraan yang dipilih.</small>
                </div>
                <button class="btn btn-primary-parkir btn-lg w-100">
                    <i class="bi bi-box-arrow-in-down"></i> Proses Masuk
                </button>
            </form>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card card-parkir p-4">
            <h6><i class="bi bi-info-circle"></i> Cara Kerja Smart Parking</h6>
            <ul class="text-muted small mb-0">
                <li>Sistem mendeteksi slot tersedia dan menolak area yang penuh.</li>
                <li>Kode tiket unik dibuat otomatis (TKT-YYYYMMDD-XXXX).</li>
                <li>Satu kendaraan tidak boleh punya 2 tiket aktif.</li>
                <li>Biaya dihitung otomatis saat kendaraan keluar.</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Filter dropdown area berdasarkan jenis kendaraan terdaftar
const vehicles = @json($vehicleOptions);
const areaSelect = document.getElementById('parking_area_id');
const allOptions = @json($areaOptions);

function refreshAreas() {
    const plate = document.getElementById('plate_number').value.trim().toUpperCase();
    const v = vehicles.find(x => x.plate === plate);
    const type = v ? v.type : null;
    areaSelect.innerHTML = '<option value="">-- Deteksi otomatis (slot terbanyak) --</option>';
    allOptions.filter(a => !type || a.type === 'semua' || a.type === type).forEach(a => {
        const opt = document.createElement('option');
        opt.value = a.id;
        opt.textContent = `${a.name} — sisa ${a.avail} slot (${a.type === 'semua' ? 'Semua' : a.type})`;
        areaSelect.appendChild(opt);
    });
}
document.getElementById('plate_number').addEventListener('change', refreshAreas);
document.getElementById('plate_number').addEventListener('input', refreshAreas);
</script>
@endsection
