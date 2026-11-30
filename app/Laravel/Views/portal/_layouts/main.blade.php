<!DOCTYPE html>
<html lang="en">

<head>
    @include('portal._components.metas')
    @include('portal._components.styles')
    @include('portal._components.fonts')
    @yield('portal-styles')
    <title>{{ $page_title ?? 'Member Portal' }} &mdash; {{ $website_name ?? 'The Blogs' }}</title>
</head>

<body>
    <div class="portal-shell">
        @include('portal._components.sidebar')
        <div class="portal-workspace">
            @include('portal._components.topbar')
            <main class="portal-content">
                @include('portal._components.alerts')
                @yield('portal-content')
            </main>
        </div>
    </div>

    @include('portal._components.scripts')
    @yield('portal-scripts')
</body>

</html>
