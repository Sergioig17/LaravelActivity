<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Agenda' }}</title>
    @vite(['resources/js/app.js'])
</head>
<body>
    <div>
        {{ $slot }}
    </div>
</body>
</html>
