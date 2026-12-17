<?php

namespace App\Http\Controllers;

use App\Services\ParkingCapacityManager;
use App\Models\ParkingTicket;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct(private ParkingCapacityManager $capacityManager) {}

    public function index()
    {
        $today = Carbon::today();

        $stats = [
            'kendaraan_hari_ini' => ParkingTicket::whereDate('check_in_at', $today)->count(),
            'sedang_parkir' => ParkingTicket::where('status', 'parkir')->count(),
            'keluar_hari_ini' => ParkingTicket::whereDate('check_out_at', $today)->count(),
            'pendapatan_hari_ini' => (float) Payment::whereDate('paid_at', $today)->sum('amount'),
        ];

        $occupancy = $this->capacityManager->overallOccupancy();
        $warnings = $this->capacityManager->almostFullAreas();

        // Grafik pendapatan 7 hari terakhir
        $revenueChart = Payment::select(
                DB::raw('DATE(paid_at) as date'),
                DB::raw('SUM(amount) as total')
            )
            ->where('paid_at', '>=', Carbon::today()->subDays(6))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->toDateString();
            $chartLabels[] = Carbon::parse($date)->format('d/m');
            $chartData[] = (float) ($revenueChart[$date] ?? 0);
        }

        $recentTickets = ParkingTicket::with(['vehicle', 'parkingArea'])
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard', compact(
            'stats', 'occupancy', 'warnings', 'chartLabels', 'chartData', 'recentTickets'
        ));
    }
}
