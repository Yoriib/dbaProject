@extends('template.main')
@section('title', 'Edit Service')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">
            <h2 class="mb-4 fw-bold">Edit service</h2>

            @include('template.alerts')

            <form action="{{ route('services.update', $service->Service_id) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Service ID</label>
                        <input type="text" class="form-control py-2" value="{{ $service->Service_id }}" disabled>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Vehicle</label>
                        <select class="form-select py-2" name="License_plate">
                            @foreach ($vehicles as $vehicle)
                                <option value="{{ $vehicle->License_plate }}"
                                    {{ old('License_plate', $service->License_plate) == $vehicle->License_plate ? 'selected' : '' }}>
                                    {{ $vehicle->License_plate }} ({{ $vehicle->vehicle_type }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Maintenance type</label>
                        <select class="form-select py-2" name="Maintenance_type_id">
                            @foreach ($types as $type)
                                <option value="{{ $type->Maintenance_type_id }}"
                                    {{ old('Maintenance_type_id', $service->Maintenance_type_id) == $type->Maintenance_type_id ? 'selected' : '' }}>
                                    {{ $type->Name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3 mb-3">
                        <label class="form-label text-secondary">Start date</label>
                        <input type="date" class="form-control py-2" name="Service_date_start"
                            value="{{ old('Service_date_start', $service->Service_date_start ? \Carbon\Carbon::parse($service->Service_date_start)->format('Y-m-d') : '') }}">
                    </div>

                    <div class="col-12 col-md-6 col-lg-3 mb-3">
                        <label class="form-label text-secondary">End date</label>
                        <input type="date" class="form-control py-2" name="Service_date_end"
                            value="{{ old('Service_date_end', $service->Service_date_end ? \Carbon\Carbon::parse($service->Service_date_end)->format('Y-m-d') : '') }}">
                    </div>

                    <div class="col-12 col-md-6 col-lg-3 mb-3">
                        <label class="form-label text-secondary">Status</label>
                        <select class="form-select py-2" name="S_status">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}"
                                    {{ old('S_status', $service->S_status) == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3 mb-3">
                        <label class="form-label text-secondary">Cost</label>
                        <input type="number" class="form-control py-2" name="Service_total_cost" min="0"
                            value="{{ old('Service_total_cost', $service->Service_total_cost) }}">
                    </div>

                    <div class="col-12 mb-3">
                        <div class="form-text">
                            Completing a service needs an end date. The cost is added to the vehicle's maintenance
                            total when the status becomes Completed.
                        </div>
                    </div>

                    <div class="row g-0 mt-4">
                        <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">Save changes</button>
                            <a href="{{ route('services.index') }}" class="btn border-0 px-4">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
