<?php

namespace App\Http\Controllers;

use App\Exceptions\InvalidParkingTransactionException;
use App\Exceptions\ParkingAreaFullException;
use App\Exceptions\ParkingTicketNotFoundException;
use App\Exceptions\VehicleAlreadyParkedException;
use App\Models\ParkingTicket;
use App\Models\Vehicle;
use App\Services\ParkingCapacityManager;
use App\Services\ParkingTransactionService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(
        private ParkingTransactionService $transactionService,
        private ParkingCapacityManager $capacityManager,
        private \App\Domain\Parking\ParkingFeeCalculator $feeCalculator,
    ) {}

    /**
     * Tiket yang sedang aktif (kendaraan sedang parkir).
     */
    public function active()
    {
        $tickets = ParkingTicket::with(['vehicle', 'parkingArea', 'user'])
            ->where('status', 'parkir')
            ->latest('check_in_at')
            ->get();

        $warnings = $this->capacityManager->almostFullAreas();

        return view('tickets.active', compact('tickets', 'warnings'));
    }

    /**
     * Form check-in kendaraan masuk.
     */
    public function create()
    {
        $vehicles = Vehicle::orderBy('plate_number')->get();

        // Semua area aktif yang masih punya slot; filtering tipe dilakukan di view/JS
        $areas = \App\Models\ParkingArea::where('status', 'aktif')->get()
            ->filter(fn ($a) => $a->availableSlots() > 0)
            ->sortByDesc(fn ($a) => $a->availableSlots())
            ->values();

        $vehicleOptions = $vehicles->map(fn ($v) => [
            'plate' => $v->plate_number,
            'type' => $v->vehicle_type,
            'owner' => $v->owner_name,
            'label' => $v->typeLabel(),
        ])->values();

        $areaOptions = $areas->map(fn ($a) => [
            'id' => $a->id,
            'name' => $a->name,
            'type' => $a->vehicle_type,
            'avail' => $a->availableSlots(),
        ])->values();

        return view('tickets.create', compact('vehicles', 'areas', 'vehicleOptions', 'areaOptions'));
    }

    /**
     * Proses check-in.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'plate_number' => ['required', 'string', 'max:20'],
            'parking_area_id' => ['nullable', 'integer', 'exists:parking_areas,id'],
        ]);

        try {
            $ticket = $this->transactionService->checkIn(
                $data['plate_number'],
                $data['parking_area_id'] ?? null,
                $request->user()
            );
        } catch (VehicleAlreadyParkedException|ParkingAreaFullException|InvalidParkingTransactionException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->route('tickets.active')
            ->with('success', "Kendaraan masuk berhasil. Tiket: {$ticket->ticket_code}");
    }

    /**
     * Detail tiket + form checkout.
     */
    public function show(ParkingTicket $ticket)
    {
        $ticket->load(['vehicle', 'parkingArea', 'user', 'payment']);

        // Estimasi biaya berjalan untuk tiket aktif (hitung s/d saat ini)
        $feeEstimate = null;
        if ($ticket->isActive()) {
            $rate = \App\Models\ParkingRate::findActiveForType($ticket->vehicle->vehicle_type);
            if ($rate) {
                $minutes = (int) $ticket->check_in_at->diffInMinutes(now());
                $feeEstimate = $this->feeCalculator->breakdown($minutes, $rate);
                $feeEstimate['formatted_total'] = $this->feeCalculator->formattedTotal($minutes, $rate);
            }
        }

        return view('tickets.show', compact('ticket', 'feeEstimate'));
    }

    /**
     * Proses check-out + pembayaran.
     */
    public function checkout(Request $request, ParkingTicket $ticket)
    {
        $data = $request->validate([
            'payment_method' => ['required', 'in:tunai,transfer,qris'],
        ]);

        try {
            $ticket = $this->transactionService->checkOut(
                $ticket->ticket_code,
                $data['payment_method'],
                $request->user()
            );
        } catch (ParkingTicketNotFoundException|InvalidParkingTransactionException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', "Pembayaran berhasil. Total: Rp " . number_format($ticket->total_fee, 0, ',', '.'));
    }

    /**
     * Riwayat semua transaksi.
     */
    public function history(Request $request)
    {
        $query = ParkingTicket::with(['vehicle', 'parkingArea', 'user', 'payment'])->latest('check_in_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                  ->orWhereHas('vehicle', fn ($v) => $v->where('plate_number', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query->paginate(15)->withQueryString();

        return view('tickets.history', compact('tickets'));
    }
}
