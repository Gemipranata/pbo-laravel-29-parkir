<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::with('creator')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('plate_number', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('vehicle_type', $request->type);
        }

        $vehicles = $query->paginate(10)->withQueryString();

        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        // Petugas boleh mendaftarkan kendaraan baru agar bisa check-in
        return view('vehicles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number'],
            'vehicle_type' => ['required', 'in:motor,mobil'],
            'owner_name' => ['required', 'string', 'max:100'],
        ]);

        $data['plate_number'] = strtoupper($data['plate_number']);
        $data['created_by'] = $request->user()->id;

        Vehicle::create($data);

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['parkingTickets' => fn ($q) => $q->latest()->limit(10), 'parkingTickets.payment']);
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $this->authorizeAdmin();
        return view('vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'plate_number' => ['required', 'string', 'max:20', 'unique:vehicles,plate_number,' . $vehicle->id],
            'vehicle_type' => ['required', 'in:motor,mobil'],
            'owner_name' => ['required', 'string', 'max:100'],
        ]);

        $data['plate_number'] = strtoupper($data['plate_number']);
        $vehicle->update($data);

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil diperbarui.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $this->authorizeAdmin();

        if ($vehicle->isParked()) {
            return back()->with('error', 'Kendaraan masih memiliki tiket parkir aktif. Tidak dapat dihapus.');
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil dihapus.');
    }

    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Hanya admin yang dapat mengelola data kendaraan.');
    }
}
