@extends('template.main')
@section('title', 'Drivers')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">

            <h2 class="mb-4 fw-bold d-flex justify-content-between align-items-center">
                Drivers
                <a href="{{ route('drivers.create') }}" class="btn btn-dark py-2 w-auto px-4">Add Driver</a>
            </h2>

            @include('template.alerts')

            <form action="{{ route('drivers.index') }}" method="GET" class="row g-3 align-items-end mb-5">
                <div class="col-12 col-md-6">
                    <input type="search" class="form-control" name="search" placeholder="Search name or email"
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
                    <a href="{{ route('drivers.index') }}" class="btn border-0 px-4">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Ongoing assignment</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($drivers as $driver)
                            <tr>
                                <td class="fw-semibold">{{ $driver->Driver_id }}</td>
                                <td>{{ implode(' ', array_filter([$driver->First_name, $driver->Middle_name, $driver->Last_name])) }}</td>
                                <td>{{ $driver->Email }}</td>
                                <td>{{ $driver->Phone_num }}</td>
                                <td>@include('template.statusBadge', ['status' => $driver->D_status])</td>
                                <td>
                                    @if ($driver->ongoing_assignments_count > 0)
                                        <span class="badge bg-primary bg-opacity-10 text-primary">Yes</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger">No</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-3">
                                        <a href="{{ route('drivers.edit', $driver->Driver_id) }}"
                                            class="text-decoration-none">Edit</a>

                                        <form action="{{ route('drivers.destroy', $driver->Driver_id) }}" method="POST"
                                            class="d-inline m-0"
                                            onsubmit="return confirm('Delete {{ $driver->First_name }} {{ $driver->Last_name }}? This cannot be undone.')">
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
                                <td colspan="7" class="text-center py-4 text-muted">No drivers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
