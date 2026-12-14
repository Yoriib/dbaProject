<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesDatabase;
use App\Http\Requests\MaintenanceTypeRequest;
use App\Models\MaintenanceType;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class MaintenanceTypeController extends Controller
{
    use HandlesDatabase;

    public function index(Request $request){

        $query = MaintenanceType::withCount('services');

        if ($request->filled('search')){
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('Maintenance_type_id', 'like', "%{$search}%")
                ->orWhere('Name', 'like', "%{$search}%");
            });
        }

        $types = $query->orderBy('Name')->get();

        return view('fleet.maintenanceTypes', compact('types'));
    }

    public function create(){
        return view('fleet.addMaintenanceType');
    }

    public function store(MaintenanceTypeRequest $request){
        try {
            MaintenanceType::create($request->validated());
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return redirect()->route('maintenance-types.index')->with('success', 'Maintenance type saved');
    }

    public function edit(MaintenanceType $maintenanceType){
        return view('fleet.editMaintenanceType', ['type' => $maintenanceType]);
    }

    public function update(MaintenanceTypeRequest $request, MaintenanceType $maintenanceType){
        try {
            $maintenanceType->update($request->validated());
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return redirect()->route('maintenance-types.index')->with('success', 'Maintenance type updated');
    }

    public function destroy(MaintenanceType $maintenanceType){
        try {
            $maintenanceType->delete();
        } catch (QueryException $e) {
            // ON DELETE RESTRICT: a type that services use stays for their history.
            return redirect()->route('maintenance-types.index')
                ->with('error', "{$maintenanceType->Name} is used by existing services, so it can't be deleted.");
        }

        return redirect()->route('maintenance-types.index')->with('success', 'Maintenance type deleted');
    }
}
