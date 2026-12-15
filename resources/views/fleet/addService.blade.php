@extends('template.main')
@section('title', 'New Service')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">
            <h2 class="mb-4 fw-bold">New service</h2>

            @include('template.alerts')

            <form action="{{ route('services.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Service ID</label>
                        <input type="text" class="form-control py-2" name="Service_id" placeholder="S51" maxlength="3"
                            value="{{ old('Service_id', $nextId ?? '') }}" required>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Vehicle</label>
                        <select class="form-select py-2" name="License_plate" required>
                            <option value="">Select a vehicle</option>
                            @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->License_plate }}"
                                    {{ old('License_plate') == $vehicle->License_plate ? 'selected' : '' }}>
                                    {{ $vehicle->License_plate }} ({{ $vehicle->vehicle_type }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Maintenance type</label>
                        <select class="form-select py-2" name="Maintenance_type_id" required>
                            <option value="">Select a type</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->Maintenance_type_id }}"
                                    {{ old('Maintenance_type_id') == $type->Maintenance_type_id ? 'selected' : '' }}>
                                    {{ $type->Name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Start date</label>
                        <input type="date" class="form-control py-2" name="Service_date_start"
                            value="{{ old('Service_date_start', now()->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Status</label>
                        <select class="form-select py-2" name="S_status">
                            @foreach (['Scheduled', 'Ongoing'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('S_status', 'Scheduled') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Estimated cost</label>
                        <input type="number" class="form-control py-2" name="Service_total_cost" min="0"
                            value="{{ old('Service_total_cost', 0) }}">
                        <div class="form-text">The final cost is entered when the service is finished.</div>
                    </div>

                    <div class="row g-0 mt-4">
                        <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">Save service</button>
                            <a href="{{ route('services.index') }}" class="btn border-0 px-4">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
