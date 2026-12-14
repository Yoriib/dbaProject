@extends('template.main')
@section('title', 'Edit Vehicle')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">
            <h2 class="mb-4 fw-bold">Edit vehicle</h2>

            @include('template.alerts')


            <form action="{{ route('vehicles.update', $vehicle->License_plate) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">License plate</label>
                        <input type="text" class="form-control py-2" value="{{ $vehicle->License_plate }}" disabled>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Driver</label>
                        <select class="form-select py-2" name="Driver_id">
                            @foreach ($drivers as $driver)
                                <option value="{{ $driver->Driver_id }}"
                                    {{ old('Driver_id', $vehicle->Driver_id) == $driver->Driver_id ? 'selected' : '' }}>
                                    {{ $driver->First_name }} {{ $driver->Last_name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Only drivers without a vehicle are listed, plus this vehicle's current driver.</div>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Vehicle type</label>
                        <input type="text" class="form-control py-2" name="vehicle_type"
                            value="{{ old('vehicle_type', $vehicle->vehicle_type) }}">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Fuel type</label>
                        <input type="text" class="form-control py-2" name="fuel_type"
                            value="{{ old('fuel_type', $vehicle->fuel_type) }}">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Fuel capacity</label>
                        <input type="number" class="form-control py-2" name="fuel_capacity"
                            value="{{ old('fuel_capacity', $vehicle->fuel_capacity) }}">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Current mileage</label>
                        <input type="number" class="form-control py-2" name="Cur_mileage"
                            value="{{ old('Cur_mileage', $vehicle->Cur_mileage) }}">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Status</label>
                        <select class="form-select py-2" name="V_status">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}"
                                    {{ old('V_status', $vehicle->V_status) == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <div class="form-text">
                            Fuel and maintenance totals update automatically when assignments and services are completed.
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">Save changes</button>
                            <a href="{{ route('vehicles.index') }}" class="btn border-0 px-4">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
