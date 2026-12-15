@extends('template.main')
@section('title', 'Assignments')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">

            <h2 class="mb-4 fw-bold d-flex justify-content-between align-items-center">
                Assignments
                <a href="{{ route('assignments.create') }}" class="btn btn-dark py-2 w-auto px-4">New Assignment</a>
            </h2>

            @include('template.alerts')

            <form action="{{ route('assignments.index') }}" method="GET" class="row g-3 align-items-end mb-5">
                <div class="col-12 col-md-6">
                    <input type="search" class="form-control" name="search"
                        placeholder="Search ID, driver, plate or cargo" value="{{ request('search') }}">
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
                    <a href="{{ route('assignments.index') }}" class="btn border-0 px-4">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Driver</th>
                            <th>Vehicle</th>
                            <th>Cargo</th>
                            <th class="text-end">Start</th>
                            <th class="text-end">End</th>
                            <th class="text-end">Fuel cost</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($assignments as $assignment)
                            <tr>
                                <td class="fw-semibold">{{ $assignment->Assignment_id }}</td>
                                <td>{{ $assignment->driver?->First_name }} {{ $assignment->driver?->Last_name }}</td>
                                <td>{{ $assignment->License_plate }}</td>
                                <td>{{ $assignment->Cargo }}</td>
                                <td class="text-end">{{ $assignment->Start_Mileage !== null ? number_format($assignment->Start_Mileage) : '-' }}</td>
                                <td class="text-end">{{ $assignment->End_Mileage !== null ? number_format($assignment->End_Mileage) : '-' }}</td>
                                <td class="text-end">{{ $assignment->A_Status == 'Completed' ? '₱' . number_format($assignment->Current_fuel_cost) : '-' }}</td>
                                <td>@include('template.statusBadge', ['status' => $assignment->A_Status])</td>

                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-3">
                                        @if ($assignment->A_Status == 'Scheduled')
                                            <form action="{{ route('assignments.start', $assignment->Assignment_id) }}"
                                                method="POST" class="d-inline m-0">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit"
                                                    class="btn btn-link text-primary text-decoration-none p-0 m-0">
                                                    <strong>Start</strong>
                                                </button>
                                            </form>
                                        @endif

                                        @if (in_array($assignment->A_Status, ['Ongoing', 'Delayed']))
                                            <button type="button"
                                                class="btn btn-link text-success text-decoration-none p-0 m-0"
                                                data-bs-toggle="modal" data-bs-target="#finishRunModal"
                                                data-action="{{ route('assignments.complete', $assignment->Assignment_id) }}"
                                                data-id="{{ $assignment->Assignment_id }}"
                                                data-plate="{{ $assignment->License_plate }}"
                                                data-start="{{ $assignment->Start_Mileage }}">
                                                <strong>Finish</strong>
                                            </button>
                                        @endif

                                        <a href="{{ route('assignments.edit', $assignment->Assignment_id) }}"
                                            class="text-decoration-none">Edit</a>

                                        <form action="{{ route('assignments.destroy', $assignment->Assignment_id) }}"
                                            method="POST" class="d-inline m-0"
                                            onsubmit="return confirm('Delete assignment {{ $assignment->Assignment_id }}? This cannot be undone.')">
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
                                <td colspan="9" class="text-center py-4 text-muted">No assignments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Finish run: one modal reused by every row's Finish button --}}
    <div class="modal fade" id="finishRunModal" tabindex="-1" aria-labelledby="finishRunLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="" class="modal-content border-0">
                @csrf
                @method('PUT')

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="finishRunLabel">Finish run <span data-fill="id"
                            class="text-secondary"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="text-secondary small mb-4">
                        Vehicle <strong data-fill="plate"></strong>. Enter the final fuel cost for the whole run. It is
                        added to the vehicle's total fuel cost.
                    </p>

                    <div class="mb-3">
                        <label class="form-label text-secondary">End mileage</label>
                        <input type="number" class="form-control py-2" name="End_Mileage" min="0" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label text-secondary">Final fuel cost</label>
                        <div class="input-group">
                            <span class="input-group-text">₱</span>
                            <input type="number" class="form-control py-2" name="Current_fuel_cost" min="0"
                                step="1" placeholder="50000" required>
                        </div>
                        <div class="form-text">Total for this run, whole pesos, no commas (for example 50000).</div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-dark px-4 py-2">Finish run</button>
                    <button type="button" class="btn border-0 px-4" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('finishRunModal').addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const form = this.querySelector('form');

            form.action = button.dataset.action;
            this.querySelector('[data-fill="id"]').textContent = button.dataset.id;
            this.querySelector('[data-fill="plate"]').textContent = button.dataset.plate;

            const end = form.querySelector('[name="End_Mileage"]');
            end.min = button.dataset.start || 0;
            end.value = '';
            form.querySelector('[name="Current_fuel_cost"]').value = '';
        });
    </script>
@endsection
