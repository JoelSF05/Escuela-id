<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0E3B66">
    <title>Mi ID Card | Escuela de Liderazgo</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="account-page">
    <main class="account-shell id-card-shell">
        <header class="id-card-page-header">
            <a class="brand account-brand" href="{{ route('home') }}">
                <img class="brand-logo" src="{{ asset('images/integridad-logo.png') }}" alt="">
                <span class="brand-name">Escuela de<br><strong>Liderazgo</strong></span>
            </a>
            <form action="{{ route('account.logout') }}" method="POST">
                @csrf
                <button class="button button-outline" type="submit">Cerrar sesión</button>
            </form>
        </header>
        <section class="id-card" aria-label="Credencial de usuario">
            <div class="id-card-accent"></div>
            <div class="id-card-heading">
                <img src="{{ asset('images/integridad-logo.png') }}" alt="">
                <div>
                    <span>ESCUELA DE LIDERAZGO</span>
                    <strong>ID CARD · FORMACIÓN CIUDADANA</strong>
                </div>
                <span class="id-card-status">APROBADO</span>
            </div>
            <div class="id-card-main">
                <div class="id-card-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</div>
                <div class="id-card-details">
                    <span class="id-card-label">NOMBRE DEL PARTICIPANTE</span>
                    <h1>{{ $user->name }}</h1>
                    <div class="id-card-data">
                        <div>
                            <span class="id-card-label">FECHA DE NACIMIENTO</span>
                            <strong>{{ $user->birth_date->format('d / m / Y') }}</strong>
                        </div>
                        <div>
                            <span class="id-card-label">NÚMERO DE IDENTIFICACIÓN</span>
                            <strong>EL-{{ str_pad((string) $user->id, 6, '0', STR_PAD_LEFT) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
            <div class="id-card-footer">
                <span>APRENDER PARA TRANSFORMAR</span>
                <span>Miembro aprobado</span>
            </div>
        </section>
        <p class="id-card-note">Esta tarjeta identifica tu cuenta en la plataforma de Escuela de Liderazgo.</p>
        <a class="account-back-link" href="{{ route('home') }}">Volver al inicio</a>
    </main>
</body>
</html>
