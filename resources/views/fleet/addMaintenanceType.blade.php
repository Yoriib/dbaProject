@extends('template.main')
@section('title', 'Add Maintenance Type')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">
            <h2 class="mb-4 fw-bold">Add maintenance type</h2>

            @include('template.alerts')

            <form action="{{ route('maintenance-types.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Code</label>
                        <input type="text" class="form-control py-2 text-uppercase" name="Maintenance_type_id"
                            placeholder="OIL" maxlength="3" value="{{ old('Maintenance_type_id') }}" required>
                        <div class="form-text">3 letters or numbers. It can't be changed later.</div>
                    </div>

                    <div class="col-12 col-md-8 mb-3">
                        <label class="form-label text-secondary">Name</label>
                        <input type="text" class="form-control py-2" name="Name" placeholder="Oil Change"
                            maxlength="50" value="{{ old('Name') }}" required>
                    </div>

                    <div class="row g-0 mt-4">
                        <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">Save type</button>
                            <a href="{{ route('maintenance-types.index') }}" class="btn border-0 px-4">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
