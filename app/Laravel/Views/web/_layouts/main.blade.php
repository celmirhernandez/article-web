<!DOCTYPE html>
<html lang="en">

<head>
    @include('web._components.metas')
    @include('web._components.styles')

    @include('web._components.fonts')
    {{-- @stack('head') --}}

    @yield('page-style')
    <title>{{ $page_title }}</title>
</head>

<body class="font-body">
    <header>
        @include('web._components.topbar')
    </header>


    <main class="container-fluid">
        @yield('content')
    </main>

    <footer>
        @include('web._components.footer')
    </footer>

    @include('web._components.scripts')
</body>

</html>
