@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('content')

@if($warnings->isNotEmpty())
<div class="alert alert-warning alert-custom mb-4">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <strong>Peringatan Kapasitas:</strong>
    @foreach($warnings as $w)
        Area <strong>{{ $w->name }}</strong> hampir penuh ({{ $w->occupancyPercentage() }}%).
    @endforeach
</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Kendaraan Hari Ini</small>
                    <h3 class="mb-0">{{ $stats['kendaraan_hari_ini'] }}</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-car-front-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card kuning p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Sedang Parkir</small>
                    <h3 class="mb-0">{{ $stats['sedang_parkir'] }}</h3>
                </div>
                <div class="stat-icon" style="background:#fef9c3;color:#a16207"><i class="bi bi-p-circle-fill"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Kendaraan Keluar</small>
                    <h3 class="mb-0">{{ $stats['keluar_hari_ini'] }}</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-box-arrow-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted">Pendapatan Hari Ini</small>
                    <h3 class="mb-0" style="font-size:1.3rem">Rp {{ number_format($stats['pendapatan_hari_ini'], 0, ',', '.') }}</h3>
                </div>
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-parkir p-4 mb-4">
            <h6 class="mb-3"><i class="bi bi-graph-up"></i> Pendapatan 7 Hari Terakhir</h6>
            <canvas id="revenueChart" height="110"></canvas>
        </div>

        <div class="card card-parkir p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0"><i class="bi bi-clock-history"></i> Aktivitas Parkir Terbaru</h6>
                <a href="{{ route('tickets.history') }}" class="btn btn-sm btn-outline-success">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr>
                        <th>Kode Tiket</th><th>Nomor Polisi</th><th>Area</th><th>Masuk</th><th>Status</th>
                    </tr></thead>
                    <tbody>
                    @forelse($recentTickets as $t)
                        <tr>
                            <td><code>{{ $t->ticket_code }}</code></td>
                            <td>{{ $t->vehicle->plate_number }}</td>
                            <td>{{ $t->parkingArea->name }}</td>
                            <td>{{ $t->check_in_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($t->status === 'parkir')
                                    <span class="badge badge-status-parkir">Parkir</span>
                                @else
                                    <span class="badge badge-status-keluar">Keluar</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada aktivitas parkir.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-parkir p-4 mb-4">
            <h6 class="mb-3"><i class="bi bi-pie-chart"></i> Kapasitas Parkir</h6>
            <div class="d-flex justify-content-between mb-2">
                <span>Terisi</span><strong>{{ $occupancy['occupied'] }} / {{ $occupancy['capacity'] }}</strong>
            </div>
            <div class="progress progress-parkir mb-2">
                <div class="progress-bar" style="background:var(--hijau);width: {{ $occupancy['percentage'] }}%"></div>
            </div>
            <small class="text-muted">{{ $occupancy['percentage'] }}% terisi — {{ $occupancy['available'] }} slot tersedia</small>
        </div>

        <div class="card card-parkir p-4">
            <h6 class="mb-3"><i class="bi bi-exclamation-diamond"></i> Area Hampir Penuh</h6>
            @forelse($warnings as $w)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>{{ $w->name }}</span>
                    <span class="badge bg-warning text-dark">{{ $w->occupancyPercentage() }}%</span>
                </div>
            @empty
                <p class="text-muted mb-0">Semua area dalam kondisi aman.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: @json($chartData),
            backgroundColor: '#166534',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>
@endsection
