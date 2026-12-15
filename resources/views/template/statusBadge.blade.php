{{-- Usage: @include('template.statusBadge', ['status' => $vehicle->V_status]) --}}
@php
    $colors = [
        'Active'    => 'success',
        'Completed' => 'success',
        'Ongoing'   => 'primary',
        'Scheduled' => 'secondary',
        'In Repair' => 'warning',
        'Delayed'   => 'warning',
        'On Leave'  => 'warning',
        'Suspended' => 'danger',
        'Cancelled' => 'danger',
        'Inactive'  => 'dark',
    ];
    $color = $colors[$status] ?? 'secondary';
    $text = match ($color) {
        'warning' => 'text-warning-emphasis',
        'dark'    => 'text-dark',
        default   => 'text-' . $color,
    };
@endphp
<span class="badge bg-{{ $color }} bg-opacity-10 {{ $text }}">{{ $status }}</span>
