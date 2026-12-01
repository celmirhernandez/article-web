<!DOCTYPE html>
<html lang="en">

<head>
    @include('backoffice._components.metas')
    @include('backoffice._components.styles')
    @include('backoffice._components.fonts')
    <title>{{ $page_title ?? ($website_name ?? 'The Blogs') }}</title>
</head>

<body>
    <header class="portal-header">
        <div class="portal-header__inner">
            <a class="portal-brand" href="{{ route('web.home') }}">{{ $website_name ?? 'The Blogs' }}</a>
            <a class="portal-header__link" href="{{ route('web.home') }}">
                Back to the Journal <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </header>

    <main class="portal-main">
        <div class="portal-card @yield('auth-card-class')">
            @if (session('notification-msg'))
                @php $notificationStatus = session('notification-status'); @endphp
                <div class="portal-alert {{ $notificationStatus === 'success' ? 'portal-alert--success' : 'portal-alert--danger' }}"
                    role="alert">
                    {{ session('notification-msg') }}
                </div>
            @endif

            @yield('auth-content')

            @hasSection('auth-switch')
                <div class="portal-rule" role="presentation"></div>
                <p class="portal-switch">@yield('auth-switch')</p>
            @endif
        </div>
    </main>

    <footer class="portal-footer">
        <div class="portal-footer__inner">
            <p>&copy; {{ date('Y') }} {{ $website_name ?? 'The Blogs' }}. All rights reserved.</p>
            <p>Admin Portal</p>
        </div>
    </footer>

    @include('backoffice._components.scripts')
</body>

</html>
