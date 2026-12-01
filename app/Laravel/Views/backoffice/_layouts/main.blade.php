<!DOCTYPE html>
<html lang="en">

<head>
    @include('backoffice._components.metas')
    @include('backoffice._components.styles')
    @include('backoffice._components.fonts')
    @yield('portal-styles')
    <title>{{ $page_title ?? 'Admin Portal' }} &mdash; {{ $website_name ?? 'The Blogs' }}</title>
</head>

<body>
    <div class="portal-shell">
        @include('backoffice._components.sidebar')
        <div class="portal-workspace">
            @include('backoffice._components.topbar')
            <main class="portal-content">
                @include('backoffice._components.alerts')
                @yield('portal-content')
            </main>
        </div>
    </div>

    @include('backoffice._components.scripts')
    @yield('portal-scripts')
</body>

</html>
