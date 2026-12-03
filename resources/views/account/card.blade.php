<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0E3B66">
    <title>Mi Perfil e ID Card | Escuela de Liderazgo</title>
    <link rel="icon" type="image/png" href="{{ asset('images/integridad-logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="account-page profile-page">
    <div class="profile-layout">
        <aside class="profile-sidebar" aria-label="Menú de perfil">
            <div class="profile-sidebar-bar">
                <a class="brand profile-brand" href="{{ route('home') }}">
                    <img class="brand-logo" src="{{ asset('images/integridad-logo.png') }}" alt="">
                    <span class="brand-name">Escuela de<br><strong>Liderazgo</strong></span>
                </a>
                <button class="menu-toggle profile-menu-toggle" type="button" aria-expanded="false" aria-controls="profile-nav" aria-label="Abrir menú de perfil" data-profile-menu-toggle>
                    <span></span><span></span><span></span>
                </button>
            </div>

            <nav class="profile-nav" id="profile-nav">
                <a class="profile-nav-link is-active" href="#resumen">Resumen / Mi Perfil</a>
                <a class="profile-nav-link" href="#id-card" data-show-id-card data-sidebar-id-card {{ (session('avatar_status') || $errors->has('avatar')) ? '' : 'hidden' }}>Mi ID Card</a>
                <a class="profile-nav-link" href="#editar-seguridad">Editar Datos y Seguridad</a>
                <form action="{{ route('account.logout') }}" method="POST">
                    @csrf
                    <button class="profile-nav-link profile-nav-logout" type="submit">Cerrar Sesión</button>
                </form>
            </nav>

            <a class="account-back-link profile-home-link" href="{{ route('home') }}">← Volver al inicio</a>
        </aside>

        <main class="profile-main">
            <header class="profile-header" id="resumen">
                <div class="profile-avatar-lg">
                    @if ($user->avatar)
                        <img src="{{ asset($user->avatar) }}" alt="Foto de perfil de {{ $user->name }}">
                    @else
                        <span aria-hidden="true">{{ mb_strtoupper(mb_substr($user->nombres, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="profile-header-info">
                    <span class="section-kicker">PERFIL DE PARTICIPANTE</span>
                    <h1>{{ $user->nombres }} {{ $user->apellidos }}</h1>
                    <p class="profile-email">{{ $user->email }}</p>
                    <div class="profile-header-actions">
                        <span class="profile-participation-badge">{{ $user->participacion }}</span>
                        <button class="button button-primary button-small" type="button" data-toggle-id-card>{{ (session('avatar_status') || $errors->has('avatar')) ? 'Esconder el ID Card' : 'Visualizar mi ID Card' }}</button>
                    </div>
                </div>
            </header>

            @if (session('avatar_status'))
                <div class="profile-alert profile-alert-success" role="status">{{ session('avatar_status') }}</div>
            @endif
            @if (session('profile_status'))
                <div class="profile-alert profile-alert-success" role="status">{{ session('profile_status') }}</div>
            @endif
            @if (session('password_status'))
                <div class="profile-alert profile-alert-success" role="status">{{ session('password_status') }}</div>
            @endif

            <section class="profile-section" id="id-card" aria-labelledby="id-card-title" {{ (session('avatar_status') || $errors->has('avatar')) ? '' : 'hidden' }}>
                <div class="profile-section-head">
                    <div>
                        <span class="section-kicker">CREDENCIAL DIGITAL INTEGRADA</span>
                        <h2 id="id-card-title">Mi ID Card</h2>
                    </div>
                </div>

                <div class="profile-id-card-grid">
                    <section class="id-card" aria-label="ID Card de usuario">
                        <div class="id-card-accent"></div>
                        <div class="id-card-heading">
                            <img src="{{ asset('images/integridad-logo.png') }}" alt="">
                            <div>
                                <span>ESCUELA DE LIDERAZGO</span>
                                <strong>ID CARD · FORMACIÓN CIUDADANA</strong>
                            </div>
                            <span class="id-card-status">{{ $user->status === 'approved' ? 'APROBADO' : strtoupper($user->status) }}</span>
                        </div>
                        <div class="id-card-main">
                            <div class="id-card-avatar">
                                @if ($user->avatar)
                                    <img src="{{ asset($user->avatar) }}" alt="Foto de {{ $user->name }}">
                                @else
                                    <span aria-hidden="true">{{ mb_strtoupper(mb_substr($user->nombres, 0, 1)) }}</span>
                                @endif
                            </div>
                            <div class="id-card-details">
                                <span class="id-card-label">NOMBRE DEL PARTICIPANTE</span>
                                <h3>{{ $user->name }}</h3>
                                <div class="id-card-data">
                                    <div>
                                        <span class="id-card-label">PARTICIPACIÓN</span>
                                        <strong>{{ $user->participacion }}</strong>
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
                            <span>Miembro {{ $user->status === 'approved' ? 'aprobado' : 'registrado' }}</span>
                        </div>
                    </section>

                    <form class="profile-card-form" action="{{ route('account.avatar.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <h3>Personalizar foto del ID Card</h3>
                        <p>Sube una imagen (JPG, PNG o WEBP, máx. 2 MB) para mostrarla en tu perfil y en tu ID Card.</p>
                        @error('avatar')<p class="auth-error" role="alert">{{ $message }}</p>@enderror
                        <label for="profile-avatar-input">Seleccionar foto de perfil</label>
                        <input id="profile-avatar-input" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" required>
                        <button class="button button-primary button-small" type="submit">Actualizar foto</button>
                    </form>
                </div>
            </section>

            <section class="profile-section" id="editar-seguridad" aria-labelledby="editar-seguridad-title">
                <div class="profile-section-head">
                    <div>
                        <span class="section-kicker">CONFIGURACIÓN DE CUENTA</span>
                        <h2 id="editar-seguridad-title">Editar Datos y Seguridad</h2>
                    </div>
                </div>

                <div class="profile-forms-grid">
                    <form class="profile-card-form" action="{{ route('account.profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <h3>Datos personales</h3>
                        <label for="profile-nombres">Nombres</label>
                        <input id="profile-nombres" name="nombres" type="text" maxlength="100" value="{{ old('nombres', $user->nombres) }}" required>
                        @error('nombres')<p class="auth-error" role="alert">{{ $message }}</p>@enderror

                        <label for="profile-apellidos">Apellidos</label>
                        <input id="profile-apellidos" name="apellidos" type="text" maxlength="100" value="{{ old('apellidos', $user->apellidos) }}" required>
                        @error('apellidos')<p class="auth-error" role="alert">{{ $message }}</p>@enderror

                        <label for="profile-email">Correo electrónico</label>
                        <input id="profile-email" name="email" type="email" maxlength="150" value="{{ old('email', $user->email) }}" required>
                        @error('email')<p class="auth-error" role="alert">{{ $message }}</p>@enderror

                        <label for="profile-celular">Celular</label>
                        <input id="profile-celular" name="celular" type="tel" maxlength="20" value="{{ old('celular', $user->celular) }}" required>
                        @error('celular')<p class="auth-error" role="alert">{{ $message }}</p>@enderror

                        <label for="profile-participacion">¿Cómo te gustaría participar en Integridad Democrática?</label>
                        <select id="profile-participacion" name="participacion" required>
                            <option value="Comunidad ID" {{ old('participacion', $user->participacion) === 'Comunidad ID' ? 'selected' : '' }}>Comunidad ID</option>
                            <option value="Voluntariado" {{ old('participacion', $user->participacion) === 'Voluntariado' ? 'selected' : '' }}>Voluntariado</option>
                        </select>
                        @error('participacion')<p class="auth-error" role="alert">{{ $message }}</p>@enderror

                        <button class="button button-primary button-small" type="submit">Guardar cambios</button>
                    </form>

                    <form class="profile-card-form" action="{{ route('account.password.update') }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <h3>Cambiar contraseña</h3>
                        <p>Por seguridad, debes validar tu contraseña actual antes de guardar una nueva.</p>

                        <label for="profile-current-password">Contraseña actual</label>
                        <input id="profile-current-password" name="current_password" type="password" autocomplete="current-password" required>
                        @error('current_password', 'passwordUpdate')<p class="auth-error" role="alert">{{ $message }}</p>@enderror

                        <label for="profile-new-password">Nueva contraseña (mínimo 10 caracteres)</label>
                        <input id="profile-new-password" name="password" type="password" minlength="10" autocomplete="new-password" required>
                        @error('password')<p class="auth-error" role="alert">{{ $message }}</p>@enderror

                        <label for="profile-password-confirmation">Confirmar nueva contraseña</label>
                        <input id="profile-password-confirmation" name="password_confirmation" type="password" minlength="10" autocomplete="new-password" required>

                        <button class="button button-outline button-small" type="submit">Actualizar contraseña</button>
                    </form>
                </div>
            </section>

            <section class="profile-indicators" aria-label="Indicadores del participante">
                <div class="profile-indicator-item">
                    <div class="profile-indicator-circle" aria-hidden="true">✓</div>
                    <strong>Estado</strong>
                    <span>{{ $user->status === 'approved' ? 'Cuenta aprobada' : ucfirst($user->status) }}</span>
                </div>
                <div class="profile-indicator-item">
                    <div class="profile-indicator-circle" aria-hidden="true">★</div>
                    <strong>Participación</strong>
                    <span>{{ $user->participacion }}</span>
                </div>
                <a class="profile-indicator-item profile-indicator-link" href="#id-card" data-show-id-card>
                    <div class="profile-indicator-circle" aria-hidden="true">▣</div>
                    <strong>Credencial</strong>
                    <span>EL-{{ str_pad((string) $user->id, 6, '0', STR_PAD_LEFT) }}</span>
                </a>
            </section>
        </main>
    </div>
    <script>
        const idCardSection = document.getElementById('id-card');
        const toggleButtons = document.querySelectorAll('[data-toggle-id-card]');
        const sidebarIdCardLink = document.querySelector('[data-sidebar-id-card]');

        const syncIdCardButtons = () => {
            if (!idCardSection) return;
            const isHidden = idCardSection.hidden;
            if (sidebarIdCardLink) {
                sidebarIdCardLink.hidden = isHidden;
            }
            toggleButtons.forEach((btn) => {
                btn.textContent = isHidden ? 'Visualizar mi ID Card' : 'Esconder el ID Card';
            });
        };

        toggleButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                if (!idCardSection) return;
                idCardSection.hidden = !idCardSection.hidden;
                syncIdCardButtons();
                if (!idCardSection.hidden) {
                    idCardSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        document.querySelectorAll('[data-show-id-card]').forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                if (!idCardSection) return;
                event.preventDefault();
                idCardSection.hidden = false;
                syncIdCardButtons();
                idCardSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        const profileSidebar = document.querySelector('.profile-sidebar');
        const profileMenuToggle = document.querySelector('[data-profile-menu-toggle]');
        if (profileSidebar && profileMenuToggle) {
            profileMenuToggle.addEventListener('click', () => {
                const isOpen = profileSidebar.classList.toggle('is-open');
                profileMenuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });

            profileSidebar.querySelectorAll('.profile-nav-link').forEach((link) => {
                link.addEventListener('click', () => {
                    profileSidebar.classList.remove('is-open');
                    profileMenuToggle.setAttribute('aria-expanded', 'false');
                });
            });
        }
    </script>
</body>
</html>
