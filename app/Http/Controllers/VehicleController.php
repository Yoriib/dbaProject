<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesDatabase;
use App\Http\Requests\VehicleRequest;
use App\Models\Assignment;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    use HandlesDatabase;

    public function index(Request $request){

        $query = Vehicle::with('driver');

        if ($request->filled('search')){
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('License_plate', 'like', "%{$search}%")
                ->orWhere('vehicle_type', 'like', "%{$search}%")
                ->orWhereHas('driver', function ($d) use ($search) {
                    $d->whereRaw("CONCAT(First_name, ' ', Last_name) like ?", ["%{$search}%"]);
                });
            });
        }

        if ($request->filled('status')){
            $query->where('V_status', $request->input('status'));
        }

        $vehicles = $query->orderBy('License_plate')->get();
        $statuses = Vehicle::STATUSES;

        return view('fleet.vehicles', compact('vehicles', 'statuses'));
    }

    public function create(){
        // A driver can only have one vehicle, so only drivers without one can be picked.
        $drivers = Driver::whereDoesntHave('vehicle')->orderBy('Last_name')->get();
        $statuses = Vehicle::STATUSES;

        return view('fleet.addVehicle', compact('drivers', 'statuses'));
    }

    public function store(VehicleRequest $request){
        try {
            Vehicle::create($request->validated());
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle saved');
    }

    public function edit(Vehicle $vehicle){
        // Drivers without a vehicle, plus this vehicle's current driver.
        $drivers = Driver::where(function ($q) use ($vehicle) {
                $q->whereDoesntHave('vehicle')->orWhere('Driver_id', $vehicle->Driver_id);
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

    public function update(VehicleRequest $request, Vehicle $vehicle){
        try {
            $vehicle->update($request->validated());
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated');
    }

    public function destroy(Vehicle $vehicle){
        try {
            $vehicle->delete();
        } catch (QueryException $e) {
            // ON DELETE RESTRICT: vehicles with service records or assignments must be kept for their history.
            return redirect()->route('vehicles.index')
                ->with('error', "{$vehicle->License_plate} has service records or assignments, so it can't be deleted. Set it to Inactive instead.");
        }

        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted');
    }
}
