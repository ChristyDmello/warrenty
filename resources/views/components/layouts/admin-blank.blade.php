<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Paperlam - Admin Login' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('logo/paperlogo.png') }}">
    <link rel="shortcut icon" href="{{ asset('logo/paperlogo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo/paperlogo.png') }}">
    @livewireStyles
</head>
<body>
    {{ $slot }}

    @livewireScripts
</body>
</html>
