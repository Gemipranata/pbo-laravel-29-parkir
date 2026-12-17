<?php

namespace App\Http\Controllers;

use App\Models\ParkingTicket;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Laporan dengan filter periode: harian / mingguan / bulanan / custom.
     */
    public function index(Request $request)
    {
        $data = $this->buildReport($request);

        return view('reports.index', $data);
    }

    /**
     * Versi cetak (tampilan bersih untuk print).
     */
    public function print(Request $request)
    {
        $data = $this->buildReport($request);

        return view('reports.print', $data);
    }

    private function buildReport(Request $request): array
    {
        [$start, $end, $period] = $this->resolvePeriod($request);

        $tickets = ParkingTicket::with(['vehicle', 'parkingArea', 'payment'])
            ->whereBetween('check_in_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->when($request->filled('plate'), function ($q) use ($request) {
                $q->whereHas('vehicle', fn ($v) => $v->where('plate_number', 'like', '%' . $request->plate . '%'));
            })
            ->latest('check_in_at')
            ->get();

        $summary = [
            'total_tiket' => $tickets->count(),
            'total_kendaraan_keluar' => $tickets->where('status', 'keluar')->count(),
            'total_sedang_parkir' => $tickets->where('status', 'parkir')->count(),
            'total_pendapatan' => (float) $tickets->sum('total_fee'),
        ];

        $daily = $tickets->where('status', 'keluar')
            ->groupBy(fn ($t) => $t->check_out_at->toDateString())
            ->map(fn ($g) => $g->sum('total_fee'));

        return [
            'tickets' => $tickets,
            'summary' => $summary,
            'start' => $start,
            'end' => $end,
            'period' => $period,
            'daily' => $daily,
            'request' => $request,
        ];
    }

    private function resolvePeriod(Request $request): array
    {
        $period = $request->get('period', 'harian');
        $today = Carbon::today();

        switch ($period) {
            case 'mingguan':
                return [$today->copy()->startOfWeek(), $today->copy()->endOfWeek(), $period];
            case 'bulanan':
                return [$today->copy()->startOfMonth(), $today->copy()->endOfMonth(), $period];
            case 'custom':
                $start = Carbon::parse($request->get('start', $today->toDateString()))->startOfDay();
                $end = Carbon::parse($request->get('end', $today->toDateString()))->endOfDay();
                return [$start, $end, $period];
            case 'harian':
            default:
                return [$today->copy()->startOfDay(), $today->copy()->endOfDay(), 'harian'];
        }
    }
}
