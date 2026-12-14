@extends('template.main')
@section('title', 'Dashboard')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">

            <h2 class="mb-4 fw-bold">Dashboard</h2>

            @include('template.alerts')

            <div class="row g-3 mb-5">
                @foreach ([
                    ['Vehicles', number_format($totals['vehicles'])],
                    ['Active drivers', number_format($totals['drivers'])],
                    ['Ongoing assignments', number_format($totals['ongoing_assignments'])],
                    ['Overdue services', number_format($totals['overdue_services'])],
                    ['Total fuel cost', '₱' . number_format($totals['fuel_cost'])],
                    ['Total maintenance cost', '₱' . number_format($totals['maintenance_cost'])],
                ] as [$label, $value])
                    <div class="col-6 col-lg-4">
                        <div class="card border-0 bg-body-tertiary h-100">
                            <div class="card-body">
                                <div class="text-secondary small">{{ $label }}</div>
                                <div class="fs-3 fw-bold">{{ $value }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="table-responsive mb-5">
                <table class="table table-hover align-middle caption-top">
                    <caption class="text-black">
                        <h5>Highest operating cost</h5>
                    </caption>
                    <thead>
                        <tr>
                            <th>Plate</th>
                            <th>Type</th>
                            <th>Driver</th>
                            <th class="text-end">Fuel</th>
                            <th class="text-end">Maintenance</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">Cost per km</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($costs as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row->License_plate }}</td>
                                <td>{{ $row->vehicle_type }}</td>
                                <td>{{ $row->driver_name }}</td>
                                <td class="text-end">₱{{ number_format($row->Total_fuel_cost) }}</td>
                                <td class="text-end">₱{{ number_format($row->Total_maintenance_cost) }}</td>
                                <td class="text-end fw-semibold">₱{{ number_format($row->total_operating_cost) }}</td>
                                <td class="text-end">{{ $row->cost_per_km !== null ? '₱' . number_format($row->cost_per_km, 2) : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No vehicles yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-responsive mb-5">
                <table class="table table-hover align-middle caption-top">
                    <caption class="text-black">
                        <h5>Overdue services</h5>
                    </caption>
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Plate</th>
                            <th>Maintenance</th>
                            <th>Was due</th>
                            <th>Days overdue</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($overdue as $row)
                            <tr>
                                <td>{{ $row->Service_id }}</td>
                                <td class="fw-semibold">{{ $row->License_plate }}</td>
                                <td>{{ $row->maintenance_type }}</td>
                                <td>{{ \Carbon\Carbon::parse($row->scheduled_for)->format('M d, Y') }}</td>
                                <td><span class="badge bg-danger bg-opacity-10 text-danger">{{ $row->days_overdue }} days</span></td>
                                <td>@include('template.statusBadge', ['status' => $row->S_status])</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Nothing is overdue.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>


        </div>
    </div>
@endsection
