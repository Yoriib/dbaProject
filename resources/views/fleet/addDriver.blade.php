@extends('template.main')
@section('title', 'Add Driver')
@section('content')
    <div class="card main-card border-0">
        <div class="card-body p-4 p-md-5">
            <h2 class="mb-4 fw-bold">Add driver</h2>

            @include('template.alerts')

            <form action="{{ route('drivers.store') }}" method="POST">
                @csrf

                <div class="row">

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Driver ID</label>
                        <input type="text" class="form-control py-2" name="Driver_id" placeholder="D51" maxlength="3"
                            value="{{ old('Driver_id', $nextId ?? '') }}" required>
                    </div>

                    <div class="col-12 col-md-8 mb-3">
                        <label class="form-label text-secondary">Status</label>
                        <select class="form-select py-2" name="D_status">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}"
                                    {{ old('D_status', 'Active') == $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">First name</label>
                        <input type="text" class="form-control py-2" name="First_name" maxlength="20"
                            value="{{ old('First_name') }}" required>
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Middle name</label>
                        <input type="text" class="form-control py-2" name="Middle_name" maxlength="20"
                            value="{{ old('Middle_name') }}">
                    </div>

                    <div class="col-12 col-md-4 mb-3">
                        <label class="form-label text-secondary">Last name</label>
                        <input type="text" class="form-control py-2" name="Last_name" maxlength="20"
                            value="{{ old('Last_name') }}" required>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Email</label>
                        <input type="email" class="form-control py-2" name="Email" placeholder="example@email.com"
                            value="{{ old('Email') }}">
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <label class="form-label text-secondary">Phone number</label>
                        <input type="text" class="form-control py-2" name="Phone_num" placeholder="09171234567"
                            maxlength="11" inputmode="numeric" value="{{ old('Phone_num') }}" required>
                    </div>

                    <div class="row g-0 mt-4">
                        <div class="col-12 col-md-auto d-flex align-items-center gap-2">
                            <button type="submit" class="btn btn-dark px-4 py-2">Save driver</button>
                            <a href="{{ route('drivers.index') }}" class="btn border-0 px-4">Cancel</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
