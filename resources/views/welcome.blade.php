<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Agenda') }}</title>
</head>
<body>

    <main>
        
        <h2>Comienza aquí</h2>
        
        @auth
        <p>Hola {{ Auth::user()->name }}, bienvenido de vuelta.</p>
        <ul>
            <li>📋 <a href="{{ url('/dashboard') }}">Ver Dashboard</a></li>
            <li>👥 <a href="{{ route('contactos.index') }}">Gestionar Contactos</a></li>
        </ul>
        @else
            <p>
                <a href="{{ route('login') }}">Iniciar Sesión</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">Registrarse</a>
                @endif
            </p>
        @endauth
    </main>
</body>
</html>
