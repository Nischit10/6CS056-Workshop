<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
</head>
<body>
    @include('components.navbar')
    @if(session('success'))<p>{{ session('success') }}</p>@endif
    @yield('content')
</body>
</html>
