@extends('template.main')
@section('title', 'Services')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">

            <h2 class="mb-4 fw-bold d-flex justify-content-between align-items-center">
                Services
                <a href="{{ route('services.create') }}" class="btn btn-dark py-2 w-auto px-4">New Service</a>
            </h2>

            @include('template.alerts')

            <form action="{{ route('services.index') }}" method="GET" class="row g-3 align-items-end mb-5">
                <div class="col-12 col-md-6">
                    <input type="search" class="form-control" name="search"
                        placeholder="Search ID, plate or maintenance type" value="{{ request('search') }}">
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
                    <a href="{{ route('services.index') }}" class="btn border-0 px-4">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vehicle</th>
                            <th>Maintenance</th>
                            <th>Started</th>
                            <th>Ended</th>
                            <th class="text-end">Cost</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td class="fw-semibold">{{ $service->Service_id }}</td>
                                <td>{{ $service->License_plate }}</td>
                                <td>{{ $service->maintenanceType?->Name }}</td>
                                <td>{{ \Carbon\Carbon::parse($service->Service_date_start)->format('M d, Y') }}</td>
                                <td>{{ $service->Service_date_end ? \Carbon\Carbon::parse($service->Service_date_end)->format('M d, Y') : '-' }}</td>
                                <td class="text-end">
                                    ₱{{ number_format($service->Service_total_cost) }}
                                    @if ($service->S_status != 'Completed')
                                        <span class="text-secondary small">est.</span>
                                    @endif
                                </td>
                                <td>@include('template.statusBadge', ['status' => $service->S_status])</td>

                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-3">
                                        @if (in_array($service->S_status, ['Ongoing', 'Delayed']))
                                            <button type="button"
                                                class="btn btn-link text-success text-decoration-none p-0 m-0"
                                                data-bs-toggle="modal" data-bs-target="#finishServiceModal"
                                                data-action="{{ route('services.complete', $service->Service_id) }}"
                                                data-id="{{ $service->Service_id }}"
                                                data-plate="{{ $service->License_plate }}"
                                                data-cost="{{ $service->Service_total_cost }}">
                                                <strong>Finish</strong>
                                            </button>
                                        @endif

                                        <a href="{{ route('services.edit', $service->Service_id) }}"
                                            class="text-decoration-none">Edit</a>

                                        <form action="{{ route('services.destroy', $service->Service_id) }}"
                                            method="POST" class="d-inline m-0"
                                            onsubmit="return confirm('Delete service {{ $service->Service_id }}? This cannot be undone.')">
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
                                <td colspan="8" class="text-center py-4 text-muted">No services found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Finish service: one modal reused by every row's Finish button --}}
    <div class="modal fade" id="finishServiceModal" tabindex="-1" aria-labelledby="finishServiceLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="" class="modal-content border-0">
                @csrf
                @method('PUT')

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="finishServiceLabel">Finish service <span data-fill="id"
                            class="text-secondary"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="text-secondary small mb-4">
                        Vehicle <strong data-fill="plate"></strong>. Today is saved as the end date, and the final
                        cost is added to the vehicle's total maintenance cost.
                    </p>

                    <div class="mb-2">
                        <label class="form-label text-secondary">Final cost</label>
                        <input type="number" class="form-control py-2" name="Service_total_cost" min="0" required>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-dark px-4 py-2">Finish service</button>
                    <button type="button" class="btn border-0 px-4" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('finishServiceModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const form = this.querySelector('form');

            form.action = button.dataset.action;
            this.querySelector('[data-fill="id"]').textContent = button.dataset.id;
            this.querySelector('[data-fill="plate"]').textContent = button.dataset.plate;
            form.querySelector('[name="Service_total_cost"]').value = button.dataset.cost || '';
        });
    </script>
@endsection
