@php
    $notificationStatus = session('notification-status');
@endphp

@if (session('notification-msg'))
    <div class="portal-alert {{ $notificationStatus === 'success' ? 'portal-alert--success' : 'portal-alert--danger' }}"
        role="alert">
        <i class="bi {{ $notificationStatus === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle' }}"
            aria-hidden="true"></i>
        <div>{{ session('notification-msg') }}</div>
    </div>
@endif
