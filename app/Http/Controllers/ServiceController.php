<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesDatabase;
use App\Http\Requests\ServiceRequest;
use App\Models\MaintenanceType;
use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    use HandlesDatabase;

    public function index(Request $request){

        $query = Service::with('maintenanceType');

        if ($request->filled('search')){
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('Service_id', 'like', "%{$search}%")
                ->orWhere('License_plate', 'like', "%{$search}%")
                ->orWhereHas('maintenanceType', function ($t) use ($search) {
                    $t->where('Name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')){
            $query->where('S_status', $request->input('status'));
        }

        $services = $query->orderBy('Service_id')->get();
        $statuses = Service::STATUSES;

        return view('fleet.services', compact('services', 'statuses'));
    }

    public function create(){
        $types = MaintenanceType::orderBy('Name')->get();

        // A service needs a maintenance type, so send the person to add one first.
        if ($types->isEmpty()) {
            return redirect()->route('maintenance-types.create')
                ->with('error', 'Add a maintenance type first. Every service needs one.');
        }

        $vehicles = Vehicle::orderBy('License_plate')->get();
        $nextId = $this->nextId(Service::class, 'Service_id', 'S');

        return view('fleet.addService', compact('vehicles', 'types', 'nextId'));
    }

    public function store(ServiceRequest $request){
        try {
            Service::create($request->validated());
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return redirect()->route('services.index')->with('success', 'Service saved');
    }

    public function edit(Service $service){
        $vehicles = Vehicle::orderBy('License_plate')->get();
        $types = MaintenanceType::orderBy('Name')->get();
        $statuses = Service::STATUSES;

        return view('fleet.editService', compact('service', 'vehicles', 'types', 'statuses'));
    }

    public function update(ServiceRequest $request, Service $service){
        try {
            $service->update($request->validated());   // the triggers keep the vehicle's maintenance total in step
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return redirect()->route('services.index')->with('success', 'Service updated');
    }

    public function destroy(Service $service){
        try {
            $service->delete();   // the trigger takes a completed service's cost back off the vehicle
        } catch (QueryException $e) {
            return redirect()->route('services.index')->with('error', $this->dbErrorMessage($e));
        }

        return redirect()->route('services.index')->with('success', 'Service deleted');
    }

    // "Finish" modal on an Ongoing or Delayed row
    public function complete(Request $request, Service $service){
        $data = $request->validate([
            'Service_total_cost' => ['required', 'integer', 'min:0'],
        ], [], [
            'Service_total_cost' => 'final cost',
        ]);

        try {
            DB::statement('CALL sp_complete_service(?, ?)', [
                $service->Service_id,
                $data['Service_total_cost'],
            ]);
        } catch (QueryException $e) {
            return redirect()->route('services.index')->with('error', $this->dbErrorMessage($e));
        }

        return redirect()->route('services.index')->with('success', "Service {$service->Service_id} completed");
    }
}
