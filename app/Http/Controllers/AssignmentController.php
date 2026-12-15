<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignmentRequest;
use App\Models\Assignment;
use App\Models\Driver;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $assignments = Assignment::with('driver')
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($q) => $q->where('A_Status', $request->input('status')))
            ->orderBy('Assignment_id')
            ->get();
        $statuses = Assignment::STATUSES;

        return view('fleet.assignments', compact('assignments', 'statuses'));
    }

    public function create()
    {
        // Only Active drivers with an Active vehicle can be assigned (the database checks it too).
        $drivers = Driver::with('vehicle')
            ->where('D_status', 'Active')
            ->whereHas('vehicle', function ($q) {
                $q->where('V_status', 'Active');
            })
            ->orderBy('Last_name')
            ->get();
        $nextId = Assignment::nextId();

        return view('fleet.addAssignment', compact('drivers', 'nextId'));
    }

    public function store(AssignmentRequest $request)
    {
        $data = $request->validated();

        // The run records the vehicle it used: the driver's one vehicle.
        $vehicle = Vehicle::where('Driver_id', $data['Driver_id'])->first();
        if (! $vehicle) {
            return back()->withInput()->with('error', 'That driver has no vehicle, so they cannot be assigned.');
        }
        $data['License_plate'] = $vehicle->License_plate;

        Assignment::create($data);

        return redirect()->route('assignments.index')->with('success', 'Assignment saved');
    }

    public function edit(Assignment $assignment)
    {
        $drivers = Driver::with('vehicle')->orderBy('Last_name')->get();
        $statuses = Assignment::STATUSES;

        return view('fleet.editAssignment', compact('assignment', 'drivers', 'statuses'));
    }

    public function update(AssignmentRequest $request, Assignment $assignment)
    {
        $data = $request->validated();

        // Keep the vehicle the run was recorded on; only point it at a new vehicle if the driver was changed.
        if ($data['Driver_id'] !== $assignment->Driver_id) {
            $vehicle = Vehicle::where('Driver_id', $data['Driver_id'])->first();
            if (! $vehicle) {
                return back()->withInput()->with('error', 'That driver has no vehicle, so they cannot be assigned.');
            }
            $data['License_plate'] = $vehicle->License_plate;
        }

        $assignment->update($data);

        return redirect()->route('assignments.index')->with('success', 'Assignment updated');
    }

    public function destroy(Assignment $assignment)
    {
        $assignment->delete();   // the trigger takes a completed run's fuel cost back off the driver's vehicle

        return redirect()->route('assignments.index')->with('success', 'Assignment deleted');
    }

    // "Start" link on a Scheduled row
    public function start(Assignment $assignment)
    {
        DB::statement('CALL sp_start_assignment(?)', [$assignment->Assignment_id]);

        return redirect()->route('assignments.index')->with('success', "Assignment {$assignment->Assignment_id} started");
    }

    // "Finish" modal on an Ongoing or Delayed row
    public function complete(Request $request, Assignment $assignment)
    {
        $data = $request->validate([
            'End_Mileage' => ['required', 'integer', 'min:' . ($assignment->Start_Mileage ?? 0)],
            'Current_fuel_cost' => ['required', 'integer', 'min:0'],
        ], [], [
            'End_Mileage' => 'end mileage',
            'Current_fuel_cost' => 'fuel cost',
        ]);

        DB::statement('CALL sp_complete_assignment(?, ?, ?)', [
            $assignment->Assignment_id,
            $data['End_Mileage'],
            $data['Current_fuel_cost'],
        ]);

        return redirect()->route('assignments.index')->with('success', "Assignment {$assignment->Assignment_id} completed");
    }
}
