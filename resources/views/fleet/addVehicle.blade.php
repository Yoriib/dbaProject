@extends('template.main')
@section('title', 'Add Vehicle')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">
            <h2 class="mb-4 fw-bold">Add vehicle</h2>

            @include('template.alerts')


            <form action="{{ route('vehicles.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">License plate</label>
                        <input type="text" class="form-control py-2" name="License_plate" placeholder="VSL-001"
                            maxlength="7" value="{{ old('License_plate') }}" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Driver</label>
                        <select class="form-select py-2" name="Driver_id" required>
                            <option value="">Select a driver</option>
                            @foreach ($drivers as $driver)
                                <option value="{{ $driver->Driver_id }}"
                                    {{ old('Driver_id') == $driver->Driver_id ? 'selected' : '' }}>
                                    {{ $driver->First_name }} {{ $driver->Last_name }}
                                </option>
                            @endforeach
                        </select>
                        @if ($drivers->isEmpty())
                            <div class="form-text text-danger">Every driver already has a vehicle. Add a driver first.</div>
                        @else
                            <div class="form-text">Only drivers without a vehicle are listed. A driver can only have one vehicle.</div>
                        @endif
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Vehicle type</label>
                        <input type="text" class="form-control py-2" name="vehicle_type" placeholder="Cargo Ship"
                            maxlength="20" value="{{ old('vehicle_type') }}" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Fuel type</label>
                        <input type="text" class="form-control py-2" name="fuel_type" placeholder="Marine Diesel"
                            maxlength="20" value="{{ old('fuel_type') }}" required>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Fuel capacity</label>
                        <div class="input-group">
                            <input type="number" class="form-control py-2" name="fuel_capacity" min="1" step="1"
                                placeholder="50000" value="{{ old('fuel_capacity') }}" required>
                            <span class="input-group-text">L</span>
                        </div>
                        <div class="form-text">Full tank size in liters, whole number above 0.</div>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Current mileage</label>
                        <input type="number" class="form-control py-2" name="Cur_mileage" min="0"
                            value="{{ old('Cur_mileage', 0) }}" required>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Status</label>
                        <select class="form-select py-2" name="V_status">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}"
                                    {{ old('V_status', 'Active') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">Save vehicle</button>
                            <a href="{{ route('vehicles.index') }}" class="btn border-0 px-4">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
