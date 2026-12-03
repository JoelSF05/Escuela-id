<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0E3B66">
    <title>Panel de administración | Escuela de Liderazgo</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="account-page">
    <main class="account-shell">
        <a class="brand account-brand" href="{{ route('home') }}">
            <img class="brand-logo" src="{{ asset('images/integridad-logo.png') }}" alt="">
            <span class="brand-name">Escuela de<br><strong>Liderazgo</strong></span>
        </a>
        <section class="account-panel">
            <span class="section-kicker">ACCESO RESTRINGIDO</span>
            <h1>Panel de administración</h1>
            <p>Ingresa con las credenciales de administrador.</p>
            @error('login')<p class="auth-error" role="alert">{{ $message }}</p>@enderror
            <form class="account-form" action="{{ route('admin.login.store') }}" method="POST">
                @csrf
                <label for="admin-username">Usuario</label>
                <input id="admin-username" name="username" type="text" maxlength="100" value="{{ old('username') }}" autocomplete="username" required autofocus>
                @error('username')<p class="auth-error" role="alert">{{ $message }}</p>@enderror
                <label for="admin-password">Contraseña</label>
                <input id="admin-password" name="password" type="password" autocomplete="current-password" required>
                @error('password')<p class="auth-error" role="alert">{{ $message }}</p>@enderror
                <button class="button button-primary" type="submit">Ingresar al panel</button>
            </form>
            <a class="account-back-link" href="{{ route('home') }}">Volver al inicio</a>
        </section>
    </main>
</body>
</html>
