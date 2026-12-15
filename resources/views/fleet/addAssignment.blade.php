@extends('template.main')
@section('title', 'New Assignment')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">
            <h2 class="mb-4 fw-bold">New assignment</h2>

            @include('template.alerts')

            <form action="{{ route('assignments.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Assignment ID</label>
                        <input type="text" class="form-control py-2" name="Assignment_id" placeholder="A51" maxlength="3"
                            value="{{ old('Assignment_id', $nextId ?? '') }}" required>
                    </div>

                    <div class="col-12 col-md-8 mb-3">
                        <label class="form-label text-secondary">Status</label>
                        <select class="form-select py-2" name="A_Status">
                            @foreach (['Scheduled', 'Ongoing'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('A_Status', 'Scheduled') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Driver</label>
                        <select class="form-select py-2" name="Driver_id" required>
                            <option value="">Select a driver</option>
                            @foreach ($drivers as $driver)
                                <option value="{{ $driver->Driver_id }}"
                                    {{ old('Driver_id') == $driver->Driver_id ? 'selected' : '' }}>
                                    {{ $driver->First_name }} {{ $driver->Last_name }} -
                                    {{ $driver->vehicle->License_plate }} ({{ $driver->vehicle->vehicle_type }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Only active drivers with an active vehicle are listed. The run uses the
                            driver's vehicle.</div>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Cargo</label>
                        <input type="text" class="form-control py-2" name="Cargo" maxlength="100"
                            value="{{ old('Cargo') }}">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Start mileage</label>
                        <input type="number" class="form-control py-2" name="Start_Mileage" min="0"
                            value="{{ old('Start_Mileage') }}">
                        <div class="form-text">Leave empty. It is filled in with the driver's vehicle mileage when the run
                            starts.</div>
                    </div>

                    <div class="row g-0 mt-4">
                        <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">Save assignment</button>
                            <a href="{{ route('assignments.index') }}" class="btn border-0 px-4">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
