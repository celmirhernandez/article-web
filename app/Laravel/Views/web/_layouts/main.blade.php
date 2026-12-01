@php
    $site = is_array($site ?? null) ? $site : [];
    $page = is_array($page ?? null) ? $page : null;
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    @include('web._components.metas')
    @include('web._components.fonts')
    @include('web._components.styles')
    @stack('page-style')
</head>
<body class="site-body">
    <a class="skip-link" href="#main-content">Skip to content</a>

    @include('web._components.topbar')

    <main id="main-content" class="site-main">
        @yield('content')
    </main>

    @include('web._components.footer')
</body>
</html>
