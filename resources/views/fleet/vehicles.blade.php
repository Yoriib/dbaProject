@extends('template.main')
@section('title', 'Vehicles')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">

            <h2 class="mb-4 fw-bold d-flex justify-content-between align-items-center">
                Vehicles
                <a href="{{ route('vehicles.create') }}" class="btn btn-dark py-2 w-auto px-4">Add Vehicle</a>
            </h2>

            @include('template.alerts')


            <form action="{{ route('vehicles.index') }}" method="GET" class="row g-3 align-items-end mb-5">
                <div class="col-12 col-md-6">
                    <input type="search" class="form-control" name="search" placeholder="Search plate or type"
                        value="{{ request('search') }}">
                </div>

                <div class="col-12 col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3 d-flex gap-2 justify-content-end">
                    <button type="submit" class="btn btn-dark px-4">Filter</button>
                    <a href="{{ route('vehicles.index') }}" class="btn border-0 px-4">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Plate</th>
                            <th>Driver</th>
                            <th>Type</th>
                            <th>Fuel</th>
                            <th class="text-end">Mileage</th>
                            <th class="text-end">Fuel cost</th>
                            <th class="text-end">Maintenance cost</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vehicles as $vehicle)
                            <tr>
                                <td class="fw-semibold">{{ $vehicle->License_plate }}</td>
                                <td>
                                    @if ($vehicle->driver)
                                        {{ $vehicle->driver->First_name }} {{ $vehicle->driver->Last_name }}
                                    @else
                                        <span class="text-secondary">Unassigned</span>
                                    @endif
                                </td>
                                <td>{{ $vehicle->vehicle_type }}</td>
                                <td>{{ $vehicle->fuel_type }}</td>
                                <td class="text-end">{{ number_format($vehicle->Cur_mileage) }}</td>
                                <td class="text-end">₱{{ number_format($vehicle->Total_fuel_cost) }}</td>
                                <td class="text-end">₱{{ number_format($vehicle->Total_maintenance_cost) }}</td>
                                <td>@include('template.statusBadge', ['status' => $vehicle->V_status])</td>

                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-3">
                                        <a href="{{ route('vehicles.edit', $vehicle->License_plate) }}"
                                            class="text-decoration-none">Edit</a>

                                        <form action="{{ route('vehicles.destroy', $vehicle->License_plate) }}"
                                            method="POST" class="d-inline m-0"
                                            onsubmit="return confirm('Delete {{ $vehicle->License_plate }}? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-link text-danger text-decoration-none p-0 m-0">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No vehicles found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
