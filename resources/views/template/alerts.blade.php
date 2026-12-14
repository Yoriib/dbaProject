{{-- Flash messages and validation errors. Included by template/main.blade.php. --}}
@if (session('success'))
    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4">
        {{ session('error') }}
    </div>
@endif

@foreach ($errors->all() as $error)
    <div class="alert alert-danger"> {{ $error }}</div>
@endforeach
