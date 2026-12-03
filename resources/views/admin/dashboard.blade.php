<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0E3B66">
    <title>Administración de usuarios | Escuela de Liderazgo</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="account-page">
    <main class="admin-shell">
        <header class="admin-header">
            <div>
                <span class="section-kicker">GESTIÓN DE CUENTAS</span>
                <h1>Panel de administración</h1>
                <p>Aprueba los registros para habilitar su ID Card.</p>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="button button-outline" type="submit">Cerrar sesión</button>
            </form>
        </header>

        @if (session('status_message'))
            <p class="admin-notice" role="status">{{ session('status_message') }}</p>
        @endif
        @error('approval')<p class="auth-error" role="alert">{{ $message }}</p>@enderror

        <section class="admin-table-card" aria-labelledby="accounts-heading">
            <div class="admin-table-heading">
                <h2 id="accounts-heading">Usuarios</h2>
                <span>{{ $users->where('status', 'pending')->count() }} pendientes</span>
            </div>
            @if ($users->isEmpty())
                <p class="empty-state">Todavía no hay cuentas registradas.</p>
            @else
                <div class="admin-table-scroll">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Celular</th>
                                <th>Participación</th>
                                <th>Estado</th>
                                <th>Revisión</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->celular }}</td>
                                    <td>{{ $user->participacion }}</td>
                                    <td><span class="account-status account-status-{{ $user->status }}">{{ $user->status === 'pending' ? 'Pendiente' : ($user->status === 'approved' ? 'Aprobado' : 'Rechazado') }}</span></td>
                                    <td>
                                        @if ($user->status === 'pending')
                                            <div class="admin-review-actions">
                                                <form action="{{ route('admin.users.status', $user) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="approved">
                                                    <button class="button button-small button-primary" type="submit">Aprobar</button>
                                                </form>
                                                <form action="{{ route('admin.users.status', $user) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button class="button button-small button-outline" type="submit">Rechazar</button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="admin-review-done">Revisado</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>
</body>
</html>
