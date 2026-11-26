<!DOCTYPE html>
<html lang="en">

<head>
    @include('backoffice._components.metas')
    @include('backoffice._components.styles')
    @include('backoffice._components.scripts')
    @include('backoffice._components.fonts')
    @yield('admin-styles')
    <title>{{ $page_title }}</title>
</head>

<body class="font-body">
    <div class="d-flex ontainer-fluid">
        @include('backoffice._components.sidebar')

        <div class="flex-grow-1 d-flex flex-column min-vh-100">
            @include('backoffice._components.topbar')
            <main class="flex-grow-1 p-4">
                @include('backoffice._components.alerts')
                @yield('admin-content')
            </main>
        </div>
    </div>

    @yield('backoffice-scripts')
</body>

</html>
