<?php

namespace App\Http\Controllers;

use App\Http\Requests\DriverRequest;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index(Request $request)
    {
        $drivers = Driver::with('vehicle')
            ->withCount([
                'assignments as ongoing_assignments_count' => function ($q) {
                    $q->whereIn('A_Status', ['Ongoing', 'Delayed']);
                },
            ])
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($q) => $q->where('D_status', $request->input('status')))
            ->orderBy('Driver_id')
            ->get();
        $statuses = Driver::STATUSES;

        return view('fleet.drivers', compact('drivers', 'statuses'));
    }

    public function create()
    {
        $statuses = Driver::STATUSES;
        $nextId = Driver::nextId();

        return view('fleet.addDriver', compact('statuses', 'nextId'));
    }

    public function store(DriverRequest $request)
    {
        Driver::create($request->validated());

        return redirect()->route('drivers.index')->with('success', 'Driver saved');
    }

    public function edit(Driver $driver)
    {
        $statuses = Driver::STATUSES;

        return view('fleet.editDriver', compact('driver', 'statuses'));
    }

    public function update(DriverRequest $request, Driver $driver)
    {
        $driver->update($request->validated());

        return redirect()->route('drivers.index')->with('success', 'Driver updated');
    }

    public function destroy(Driver $driver)
    {
        // ON DELETE RESTRICT: a driver with a vehicle or assignments stays, and the error handler says so.
        $driver->delete();

        return redirect()->route('drivers.index')->with('success', 'Driver deleted');
    }
}
