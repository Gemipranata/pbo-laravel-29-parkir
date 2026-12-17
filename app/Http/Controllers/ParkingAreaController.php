<?php

namespace App\Http\Controllers;

use App\Models\ParkingArea;
use Illuminate\Http\Request;

class ParkingAreaController extends Controller
{
    public function index()
    {
        $areas = ParkingArea::withCount(['parkingTickets as occupied' => fn ($q) => $q->where('status', 'parkir')])
            ->latest()
            ->get();

        return view('areas.index', compact('areas'));
    }

    public function create()
    {
        return view('areas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'vehicle_type' => ['required', 'in:motor,mobil,semua'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        ParkingArea::create($data);

        return redirect()->route('area.index')->with('success', 'Area parkir berhasil ditambahkan.');
    }

    public function edit(ParkingArea $area)
    {
        return view('areas.edit', compact('area'));
    }

    public function update(Request $request, ParkingArea $area)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'vehicle_type' => ['required', 'in:motor,mobil,semua'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        if ($data['capacity'] < $area->occupiedSlots()) {
            return back()->with('error', 'Kapasitas tidak boleh lebih kecil dari jumlah kendaraan yang sedang parkir.')->withInput();
        }

        $area->update($data);

        return redirect()->route('area.index')->with('success', 'Area parkir berhasil diperbarui.');
    }

    public function destroy(ParkingArea $area)
    {
        if ($area->occupiedSlots() > 0) {
            return back()->with('error', 'Area masih memiliki kendaraan yang sedang parkir.');
        }

        $area->delete();

        return redirect()->route('area.index')->with('success', 'Area parkir berhasil dihapus.');
    }
}
