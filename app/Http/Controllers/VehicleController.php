<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehicleRequest;
use App\Models\Assignment;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::with('driver')
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($q) => $q->where('V_status', $request->input('status')))
            ->orderBy('License_plate')
            ->get();
        $statuses = Vehicle::STATUSES;

        return view('fleet.vehicles', compact('vehicles', 'statuses'));
    }

    public function create()
    {
        // A driver can only have one vehicle, so only drivers without one can be picked.
        $drivers = Driver::whereDoesntHave('vehicle')->orderBy('Last_name')->get();
        $statuses = Vehicle::STATUSES;

        return view('fleet.addVehicle', compact('drivers', 'statuses'));
    }

    public function store(VehicleRequest $request)
    {
        Vehicle::create($request->validated());

        return redirect()->route('vehicles.index')->with('success', 'Vehicle saved');
    }

    public function edit(Vehicle $vehicle)
    {
        // Drivers without a vehicle, plus this vehicle's current driver (if it has one).
        $drivers = Driver::where(function ($q) use ($vehicle) {
            $q->whereDoesntHave('vehicle');
            if ($vehicle->Driver_id !== null) {
                $q->orWhere('Driver_id', $vehicle->Driver_id);
            }
        })
            ->orderBy('Last_name')
            ->get();
        $statuses = Vehicle::STATUSES;

        // The database (trg_vehicle_bu) refuses to swap the driver while this vehicle has open runs,
        // so the form shows the driver as fixed instead of failing on save.
        $driverLocked = Assignment::where('License_plate', $vehicle->License_plate)
            ->whereIn('A_Status', ['Scheduled', 'Ongoing', 'Delayed'])
            ->exists();

        return view('fleet.editVehicle', compact('vehicle', 'drivers', 'statuses', 'driverLocked'));
    }

    public function update(VehicleRequest $request, Vehicle $vehicle)
    {
        $vehicle->update($request->validated());

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated');
    }

    public function destroy(Vehicle $vehicle)
    {
        // ON DELETE RESTRICT: a vehicle with history stays, and the error handler says so.
        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted');
    }
}
