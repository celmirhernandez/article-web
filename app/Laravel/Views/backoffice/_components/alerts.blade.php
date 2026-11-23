@php
    $notificationStatus = session('notification-status');
@endphp

@if (session('notification-msg'))
    <div class="alert alert-{{ $notificationStatus === 'success' ? 'success' : 'danger' }} d-flex align-items-start gap-2 mb-4"
        role="alert">
        <i class="bi {{ $notificationStatus === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle' }}"
            aria-hidden="true"></i>
        <div>{{ session('notification-msg') }}</div>
    </div>
@endif
