<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaintenanceTypeRequest;
use App\Models\MaintenanceType;
use Illuminate\Http\Request;

class MaintenanceTypeController extends Controller
{
    public function index(Request $request)
    {
        $types = MaintenanceType::withCount('services')
            ->search($request->input('search'))
            ->orderBy('Name')
            ->get();

        return view('fleet.maintenanceTypes', compact('types'));
    }

    public function create()
    {
        return view('fleet.addMaintenanceType');
    }

    public function store(MaintenanceTypeRequest $request)
    {
        MaintenanceType::create($request->validated());

        return redirect()->route('maintenance-types.index')->with('success', 'Maintenance type saved');
    }

    public function edit(MaintenanceType $maintenanceType)
    {
        return view('fleet.editMaintenanceType', ['type' => $maintenanceType]);
    }

    public function update(MaintenanceTypeRequest $request, MaintenanceType $maintenanceType)
    {
        $maintenanceType->update($request->validated());

        return redirect()->route('maintenance-types.index')->with('success', 'Maintenance type updated');
    }

    public function destroy(MaintenanceType $maintenanceType)
    {
        // ON DELETE RESTRICT: a type that services use stays, and the error handler says so.
        $maintenanceType->delete();

        return redirect()->route('maintenance-types.index')->with('success', 'Maintenance type deleted');
    }
}
