<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceRequest;
use App\Models\MaintenanceType;
use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::with('maintenanceType')
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($q) => $q->where('S_status', $request->input('status')))
            ->orderBy('Service_id')
            ->get();
        $statuses = Service::STATUSES;

        return view('fleet.services', compact('services', 'statuses'));
    }

    public function create()
    {
        $types = MaintenanceType::orderBy('Name')->get();

        // A service needs a maintenance type, so send the person to add one first.
        if ($types->isEmpty()) {
            return redirect()->route('maintenance-types.create')
                ->with('error', 'Add a maintenance type first. Every service needs one.');
        }

        $vehicles = Vehicle::orderBy('License_plate')->get();
        $nextId = Service::nextId();

        return view('fleet.addService', compact('vehicles', 'types', 'nextId'));
    }

    public function store(ServiceRequest $request)
    {
        Service::create($request->validated());

        return redirect()->route('services.index')->with('success', 'Service saved');
    }

    public function edit(Service $service)
    {
        $vehicles = Vehicle::orderBy('License_plate')->get();
        $types = MaintenanceType::orderBy('Name')->get();
        $statuses = Service::STATUSES;

        return view('fleet.editService', compact('service', 'vehicles', 'types', 'statuses'));
    }

    public function update(ServiceRequest $request, Service $service)
    {
        $service->update($request->validated());   // the triggers keep the vehicle's maintenance total in step

        return redirect()->route('services.index')->with('success', 'Service updated');
    }

    public function destroy(Service $service)
    {
        $service->delete();   // the trigger takes a completed service's cost back off the vehicle

        return redirect()->route('services.index')->with('success', 'Service deleted');
    }

    // "Finish" modal on an Ongoing or Delayed row
    public function complete(Request $request, Service $service)
    {
        $data = $request->validate([
            'Service_total_cost' => ['required', 'integer', 'min:0'],
        ], [], [
            'Service_total_cost' => 'final cost',
        ]);

        DB::statement('CALL sp_complete_service(?, ?)', [
            $service->Service_id,
            $data['Service_total_cost'],
        ]);

        return redirect()->route('services.index')->with('success', "Service {$service->Service_id} completed");
    }
}
