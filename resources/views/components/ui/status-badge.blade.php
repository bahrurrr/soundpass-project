@props(['status', 'label' => null])
@php
    $badge = match($status) {
        'paid' => ['class' => 'status-paid', 'label' => 'Lunas'],
        'checked_in' => ['class' => 'status-checked', 'label' => 'Checked-in'],
        'cancelled' => ['class' => 'status-cancelled', 'label' => 'Dibatalkan'],
        'completed' => ['class' => 'status-checked', 'label' => 'Completed'],
        'pending' => ['class' => 'status-pending', 'label' => 'Pending'],
        default => ['class' => 'status-upcoming', 'label' => 'Upcoming'],
    };
@endphp
<span class="status-badge {{ $badge['class'] }}"><span></span>{{ $label ?? $badge['label'] }}</span>
