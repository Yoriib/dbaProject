<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesDatabase;
use App\Http\Requests\DriverRequest;
use App\Models\Driver;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    use HandlesDatabase;

    public function index(Request $request){

        $query = Driver::with('vehicle')->withCount([
            'assignments as ongoing_assignments_count' => function ($q) {
                $q->whereIn('A_Status', ['Ongoing', 'Delayed']);
            },
        ]);

        if ($request->filled('search')){
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('Driver_id', 'like', "%{$search}%")
                ->orWhereRaw("CONCAT(First_name, ' ', Last_name) like ?", ["%{$search}%"])
                ->orWhere('Email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')){
            $query->where('D_status', $request->input('status'));
        }

        $drivers = $query->orderBy('Driver_id')->get();
        $statuses = Driver::STATUSES;

        return view('fleet.drivers', compact('drivers', 'statuses'));
    }

    public function create(){
        $statuses = Driver::STATUSES;
        $nextId = $this->nextId(Driver::class, 'Driver_id', 'D');

        return view('fleet.addDriver', compact('statuses', 'nextId'));
    }

    public function store(DriverRequest $request){
        try {
            Driver::create($request->validated());
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return redirect()->route('drivers.index')->with('success', 'Driver saved');
    }

    public function edit(Driver $driver){
        $statuses = Driver::STATUSES;

        return view('fleet.editDriver', compact('driver', 'statuses'));
    }

    public function update(DriverRequest $request, Driver $driver){
        try {
            $driver->update($request->validated());
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->dbErrorMessage($e));
        }

        return redirect()->route('drivers.index')->with('success', 'Driver updated');
    }

    public function destroy(Driver $driver){
        try {
            $driver->delete();
        } catch (QueryException $e) {
            // ON DELETE RESTRICT: a driver with a vehicle or assignments stays for the history.
            return redirect()->route('drivers.index')
                ->with('error', "{$driver->First_name} {$driver->Last_name} still has a vehicle or assignments, so they can't be deleted. Set them to Inactive instead.");
        }

        return redirect()->route('drivers.index')->with('success', 'Driver deleted');
    }
}
