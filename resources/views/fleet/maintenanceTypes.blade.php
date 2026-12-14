@extends('template.main')
@section('title', 'Maintenance Types')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">

            <h2 class="mb-4 fw-bold d-flex justify-content-between align-items-center">
                Maintenance types
                <a href="{{ route('maintenance-types.create') }}" class="btn btn-dark py-2 w-auto px-4">Add Type</a>
            </h2>

            @include('template.alerts')

            <form action="{{ route('maintenance-types.index') }}" method="GET" class="row g-3 align-items-end mb-5">
                <div class="col-12 col-md-9">
                    <input type="search" class="form-control" name="search" placeholder="Search code or name"
                        value="{{ request('search') }}">
                </div>

                <div class="col-12 col-md-3 d-flex gap-2 justify-content-end">
                    <button type="submit" class="btn btn-dark px-4">Filter</button>
                    <a href="{{ route('maintenance-types.index') }}" class="btn border-0 px-4">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Services</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($types as $type)
                            <tr>
                                <td class="fw-semibold">{{ $type->Maintenance_type_id }}</td>
                                <td>{{ $type->Name }}</td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        {{ $type->services_count }} service/s
                                    </span>
                                </td>

                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-3">
                                        <a href="{{ route('maintenance-types.edit', $type->Maintenance_type_id) }}"
                                            class="text-decoration-none">Edit</a>

                                        <form action="{{ route('maintenance-types.destroy', $type->Maintenance_type_id) }}"
                                            method="POST" class="d-inline m-0"
                                            onsubmit="return confirm('Delete {{ $type->Name }}? This cannot be undone.')">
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
                                <td colspan="4" class="text-center py-4 text-muted">No maintenance types found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
