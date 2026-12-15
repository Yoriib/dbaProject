<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(){

        $totals = [
            'vehicles' => DB::table('Vehicle')->count(),
            'drivers' => DB::table('Driver')->where('D_status', 'Active')->count(),
            // Ongoing and Delayed are both "running", the same pair the triggers and lists use.
            'ongoing_assignments' => DB::table('Driver_Assignment')->whereIn('A_Status', ['Ongoing', 'Delayed'])->count(),
            'overdue_services' => DB::table('vw_overdue_services')->count(),
            'fuel_cost' => DB::table('Vehicle')->sum('Total_fuel_cost'),
            'maintenance_cost' => DB::table('Vehicle')->sum('Total_maintenance_cost'),
        ];

        $costs = DB::table('vw_vehicle_cost_summary')->orderByDesc('total_operating_cost')->limit(5)->get();
        $overdue = DB::table('vw_overdue_services')->orderByDesc('days_overdue')->limit(5)->get();

        return view('fleet.dashboard', compact('totals', 'costs', 'overdue'));
    }
}
