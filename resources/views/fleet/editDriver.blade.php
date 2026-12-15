@extends('template.main')
@section('title', 'Edit Driver')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">
            <h2 class="mb-4 fw-bold">Edit driver</h2>

            @include('template.alerts')

            <form action="{{ route('drivers.update', $driver->Driver_id) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Driver ID</label>
                        <input type="text" class="form-control py-2" value="{{ $driver->Driver_id }}" disabled>
                    </div>

                    <div class="col-12 col-md-8 mb-3">
                        <label class="form-label text-secondary">Status</label>
                        <select class="form-select py-2" name="D_status">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}"
                                    {{ old('D_status', $driver->D_status) == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">First name</label>
                        <input type="text" class="form-control py-2" name="First_name"
                            value="{{ old('First_name', $driver->First_name) }}">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Middle name</label>
                        <input type="text" class="form-control py-2" name="Middle_name"
                            value="{{ old('Middle_name', $driver->Middle_name) }}">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Last name</label>
                        <input type="text" class="form-control py-2" name="Last_name"
                            value="{{ old('Last_name', $driver->Last_name) }}">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Email</label>
                        <input type="email" class="form-control py-2" name="Email"
                            value="{{ old('Email', $driver->Email) }}">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Phone number</label>
                        <input type="text" class="form-control py-2" name="Phone_num" maxlength="11"
                            value="{{ old('Phone_num', $driver->Phone_num) }}">
                    </div>

                    <div class="row g-0 mt-4">
                        <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">Save changes</button>
                            <a href="{{ route('drivers.index') }}" class="btn border-0 px-4">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
