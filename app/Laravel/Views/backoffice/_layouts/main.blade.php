<!DOCTYPE html>
<html lang="en">

<head>
    @include('backoffice._components.metas');
    @include('backoffice._components.styles');
    @include('backoffice._components.scripts');
    @include('backoffice._components.fonts');
    <title>{{ $page_title }}</title>
</head>

<body class="font-body">
    <main class="container-fluid">
        @yield('admin-content')
    </main>
</body>

</html>
