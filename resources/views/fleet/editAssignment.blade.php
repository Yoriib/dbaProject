@extends('template.main')
@section('title', 'Edit Assignment')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">
            <h2 class="mb-4 fw-bold">Edit assignment</h2>

            @include('template.alerts')

            <form action="{{ route('assignments.update', $assignment->Assignment_id) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Assignment ID</label>
                        <input type="text" class="form-control py-2" value="{{ $assignment->Assignment_id }}" disabled>
                    </div>

                    <div class="col-12 col-md-8 mb-3">
                        <label class="form-label text-secondary">Status</label>
                        <select class="form-select py-2" name="A_Status">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}"
                                    {{ old('A_Status', $assignment->A_Status) == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            Completing an assignment needs an end mileage. The fuel cost is added to the vehicle when
                            the status becomes Completed.
                        </div>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Driver</label>
                        <select class="form-select py-2" name="Driver_id">
                            @foreach ($drivers as $driver)
                                <option value="{{ $driver->Driver_id }}"
                                    {{ old('Driver_id', $assignment->Driver_id) == $driver->Driver_id ? 'selected' : '' }}>
                                    {{ $driver->First_name }} {{ $driver->Last_name }} -
                                    {{ $driver->vehicle ? $driver->vehicle->License_plate . ' (' . $driver->vehicle->vehicle_type . ')' : 'no vehicle' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Vehicle</label>
                        <input type="text" class="form-control py-2" value="{{ $assignment->License_plate }}" disabled>
                        <div class="form-text">The vehicle this run used. It only changes if you change the driver.</div>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Cargo</label>
                        <input type="text" class="form-control py-2" name="Cargo"
                            value="{{ old('Cargo', $assignment->Cargo) }}">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Start mileage</label>
                        <input type="number" class="form-control py-2" name="Start_Mileage"
                            value="{{ old('Start_Mileage', $assignment->Start_Mileage) }}">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">End mileage</label>
                        <input type="number" class="form-control py-2" name="End_Mileage"
                            value="{{ old('End_Mileage', $assignment->End_Mileage) }}">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Fuel cost</label>
                        <input type="number" class="form-control py-2" name="Current_fuel_cost" min="0"
                            value="{{ old('Current_fuel_cost', $assignment->Current_fuel_cost) }}">
                    </div>

                    <div class="row g-0 mt-4">
                        <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">Save changes</button>
                            <a href="{{ route('assignments.index') }}" class="btn border-0 px-4">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
