<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(){

        $totals = [
            'vehicles' => DB::table('Vehicle')->count(),
            'drivers' => DB::table('Driver')->where('D_status', 'Active')->count(),
            'ongoing_assignments' => DB::table('Driver_Assignment')->where('A_Status', 'Ongoing')->count(),
            'overdue_services' => DB::table('vw_overdue_services')->count(),
            'fuel_cost' => DB::table('Vehicle')->sum('Total_fuel_cost'),
            'maintenance_cost' => DB::table('Vehicle')->sum('Total_maintenance_cost'),
        ];

        $costs = DB::table('vw_vehicle_cost_summary')->orderByDesc('total_operating_cost')->limit(5)->get();
        $overdue = DB::table('vw_overdue_services')->orderByDesc('days_overdue')->limit(5)->get();
        // vw_driver_workload: one row per driver with their one vehicle (NULL when they have none).

        return view('fleet.dashboard', compact('totals', 'costs', 'overdue'));
    }
}
