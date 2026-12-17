@extends('layouts.app')
@section('title', 'Detail Tiket')
@section('heading', 'Detail Tiket Parkir')
@section('content')
<div class="row">
    <div class="col-lg-7">
        <div class="card card-parkir p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h4 class="mb-1"><code>{{ $ticket->ticket_code }}</code></h4>
                    <span class="badge {{ $ticket->status === 'parkir' ? 'badge-status-parkir' : 'badge-status-keluar' }} fs-6">
                        {{ $ticket->status === 'parkir' ? 'SEDANG PARKIR' : 'SUDAH KELUAR' }}
                    </span>
                </div>
                <a href="{{ route('tickets.active') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
            <table class="table table-borderless mb-0">
                <tr><td class="text-muted" style="width:40%">Nomor Polisi</td><td><strong>{{ $ticket->vehicle->plate_number }}</strong> ({{ $ticket->vehicle->typeLabel() }})</td></tr>
                <tr><td class="text-muted">Pemilik</td><td>{{ $ticket->vehicle->owner_name }}</td></tr>
                <tr><td class="text-muted">Area Parkir</td><td>{{ $ticket->parkingArea->name }}</td></tr>
                <tr><td class="text-muted">Petugas</td><td>{{ $ticket->user->name }}</td></tr>
                <tr><td class="text-muted">Waktu Masuk</td><td>{{ $ticket->check_in_at->format('d/m/Y H:i:s') }}</td></tr>
                @if($ticket->check_out_at)
                <tr><td class="text-muted">Waktu Keluar</td><td>{{ $ticket->check_out_at->format('d/m/Y H:i:s') }}</td></tr>
                <tr><td class="text-muted">Durasi</td><td>{{ gmdate('H:i', $ticket->duration_minutes * 60) }} ({{ $ticket->duration_minutes }} menit)</td></tr>
                <tr><td class="text-muted">Total Biaya</td><td><strong class="text-success fs-5">Rp {{ number_format($ticket->total_fee, 0, ',', '.') }}</strong></td></tr>
                @endif
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        @if($ticket->status === 'parkir')
        <div class="card card-parkir p-4">
            <h6 class="mb-3"><i class="bi bi-cash-coin"></i> Proses Pembayaran & Keluar</h6>
            <div class="alert alert-warning py-2 small">
                <i class="bi bi-clock"></i> Kendaraan sudah parkir selama <strong>{{ $ticket->check_in_at->diffForHumans() }}</strong>.
                Biaya akan dihitung otomatis sesuai tarif {{ $ticket->vehicle->typeLabel() }}.
            </div>
            @if($feeEstimate)
            <div class="card bg-light border-0 p-3 mb-3 small">
                <div class="d-flex justify-content-between"><span>Biaya dasar</span><span>Rp {{ number_format($feeEstimate['base_fee'],0,',','.') }}</span></div>
                <div class="d-flex justify-content-between"><span>Durasi (dibulatkan {{ $feeEstimate['hours'] }} jam)</span><span>Rp {{ number_format($feeEstimate['hourly_total'],0,',','.') }}</span></div>
                @if($feeEstimate['overtime_hours'] > 0)
                <div class="d-flex justify-content-between text-danger"><span>Lembur {{ $feeEstimate['overtime_hours'] }} jam</span><span>Rp {{ number_format($feeEstimate['overtime_fee'],0,',','.') }}</span></div>
                @endif
                <hr class="my-2">
                <div class="d-flex justify-content-between fw-bold"><span>Estimasi Total</span><span class="text-success">{{ $feeEstimate['formatted_total'] }}</span></div>
            </div>
            @endif
            <form method="POST" action="{{ route('tickets.checkout', $ticket) }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                    <select name="payment_method" class="form-select" required>
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                        <option value="transfer">Transfer Bank</option>
                    </select>
                </div>
                <button class="btn btn-success w-100 btn-lg" onclick="return confirm('Proses kendaraan keluar & pembayaran?')">
                    <i class="bi bi-box-arrow-up-right"></i> Proses Keluar
                </button>
            </form>
        </div>
        @elseif($ticket->payment)
        <div class="card card-parkir p-4">
            <h6 class="mb-3"><i class="bi bi-receipt"></i> Bukti Pembayaran</h6>
            <table class="table table-sm mb-0">
                <tr><td class="text-muted">Metode</td><td>{{ $ticket->payment->methodLabel() }}</td></tr>
                <tr><td class="text-muted">Jumlah</td><td><strong>Rp {{ number_format($ticket->payment->amount, 0, ',', '.') }}</strong></td></tr>
                <tr><td class="text-muted">Status</td><td><span class="badge bg-success">{{ ucfirst($ticket->payment->status) }}</span></td></tr>
                <tr><td class="text-muted">Dibayar pada</td><td>{{ $ticket->payment->paid_at->format('d/m/Y H:i') }}</td></tr>
                <tr><td class="text-muted">Oleh</td><td>{{ $ticket->payment->receiver->name ?? '-' }}</td></tr>
            </table>
            <button class="btn btn-outline-secondary btn-sm mt-3 no-print" onclick="window.print()"><i class="bi bi-printer"></i> Cetak Struk</button>
        </div>
        @endif
    </div>
</div>
@endsection
