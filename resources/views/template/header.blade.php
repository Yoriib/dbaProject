@php
    // Links show up only once their route exists
    $links = [
        ['route' => 'dashboard',               'match' => 'dashboard',           'label' => 'Dashboard'],
        ['route' => 'vehicles.index',          'match' => 'vehicles.*',          'label' => 'Vehicles'],
        ['route' => 'drivers.index',           'match' => 'drivers.*',           'label' => 'Drivers'],
        ['route' => 'assignments.index',       'match' => 'assignments.*',       'label' => 'Assignments'],
        ['route' => 'services.index',          'match' => 'services.*',          'label' => 'Services'],
        ['route' => 'maintenance-types.index', 'match' => 'maintenance-types.*', 'label' => 'Maintenance types'],
    ];
@endphp
<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
    <div class="container-fluid">

        <a class="navbar-brand" href="{{ Route::has('dashboard') ? route('dashboard') : route('vehicles.index') }}">Fleet Manager</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                @foreach ($links as $link)
                    @if (Route::has($link['route']))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs($link['match']) ? 'active' : '' }}"
                                aria-current="{{ request()->routeIs($link['match']) ? 'page' : 'false' }}"
                                href="{{ route($link['route']) }}">{{ $link['label'] }}</a>
                        </li>
                    @endif
                @endforeach

            </ul>
        </div>

    </div>
</nav>
