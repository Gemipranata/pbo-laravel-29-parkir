<?php

namespace App\Http\Controllers;

use App\Models\ParkingRate;
use Illuminate\Http\Request;

class ParkingRateController extends Controller
{
    public function index()
    {
        $rates = ParkingRate::latest()->get();
        return view('rates.index', compact('rates'));
    }

    public function create()
    {
        return view('rates.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateRate($request);
        $data['is_active'] = true;

        // Nonaktifkan tarif lama untuk jenis kendaraan yang sama
        ParkingRate::where('vehicle_type', $data['vehicle_type'])->update(['is_active' => false]);

        ParkingRate::create($data);

        return redirect()->route('tarif.index')->with('success', 'Tarif parkir berhasil ditambahkan.');
    }

    public function edit(ParkingRate $rate)
    {
        return view('rates.edit', compact('rate'));
    }

    public function update(Request $request, ParkingRate $rate)
    {
        $data = $this->validateRate($request);
        $data['is_active'] = $request->boolean('is_active');

        if ($data['vehicle_type'] !== $rate->vehicle_type) {
            ParkingRate::where('vehicle_type', $data['vehicle_type'])
                ->where('id', '!=', $rate->id)
                ->update(['is_active' => false]);
        }

        $rate->update($data);

        return redirect()->route('tarif.index')->with('success', 'Tarif parkir berhasil diperbarui.');
    }

    public function destroy(ParkingRate $rate)
    {
        $rate->delete();
        return redirect()->route('tarif.index')->with('success', 'Tarif parkir berhasil dihapus.');
    }

    private function validateRate(Request $request): array
    {
        return $request->validate([
            'vehicle_type' => ['required', 'in:motor,mobil'],
            'base_fee' => ['required', 'numeric', 'min:0'],
            'per_hour_fee' => ['required', 'numeric', 'min:0'],
            'max_hours' => ['nullable', 'integer', 'min:1'],
            'overtime_fee' => ['required', 'numeric', 'min:0'],
        ]);
    }
}
