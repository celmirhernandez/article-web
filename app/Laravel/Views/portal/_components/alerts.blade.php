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


<style>
    .portal-alert {
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        margin-bottom: 1.35rem;
        padding: 0.75rem 0.9rem;
        border: 1px solid transparent;
        border-radius: 2px;
        font-size: 0.84rem;
        line-height: 1.5;
    }

    .portal-alert ul {
        margin: 0;
        padding-left: 1rem;
    }

    .portal-alert--danger {
        background-color: #FBECEC;
        border-color: #E7C3C3;
        color: #8A2B2B;
    }

    .portal-alert--success {
        background-color: #EAF5EE;
        border-color: #C4E0CE;
        color: #1F6B45;
    }
</style>
