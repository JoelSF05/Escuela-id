<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0E3B66">
    <meta name="description" content="Aprende sobre democracia, liderazgo y ciudadanía en la Escuela de Liderazgo.">
    <title>Escuela de Liderazgo | Aprende para transformar</title>
    <link rel="icon" type="image/png" sizes="300x300" href="{{ asset('images/integridad-logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body>
    <div id="inicio"></div>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('home') }}" aria-label="Escuela de Liderazgo, inicio">
                <img class="brand-logo" src="{{ asset('images/integridad-logo.png') }}" alt="Logo de Escuela de Liderazgo">
                <span class="brand-name">Escuela de<br><strong>Liderazgo</strong></span>
            </a>
            <form class="search-form" action="{{ route('home') }}" method="GET" role="search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                <input type="search" name="q" value="{{ $search }}" placeholder="Buscar cursos..." aria-label="Buscar talleres, webinars y cursos">
                <button type="submit" aria-label="Buscar">Buscar</button>
            </form>
            <nav class="main-nav" aria-label="Navegación principal">
                <a class="button button-outline button-small" href="#inicio">Inicio</a>
                <a class="button button-outline button-small" href="#cursos">Cursos</a>
                <a class="button button-outline button-small" href="#talleres">Calendario</a>
                <a class="button button-outline button-small nav-webinars" href="{{ route('home') }}#webinars">Webinars</a>
                <button class="button button-outline button-small" type="button" disabled>Ser instructor</button>
            </nav>
            <div class="nav-actions">
                <button class="login-link" type="button" disabled title="Inicio de sesión próximamente">Iniciar sesión</button>
                <button class="button button-primary button-small" type="button" disabled title="Registro próximamente">Registrarse</button>
            </div>
            <button class="search-toggle" type="button" aria-expanded="false" aria-label="Abrir búsqueda">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            </button>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Abrir menú de navegación">
                <span></span><span></span><span></span>
            </button>
        </div>
        <nav class="mobile-menu" id="mobile-menu" aria-label="Navegación móvil" hidden>
            <a class="button button-outline button-small" href="#inicio">Inicio</a>
            <a class="button button-outline button-small" href="#cursos">Cursos</a>
            <a class="button button-outline button-small" href="#talleres">Calendario</a>
            <a class="button button-outline button-small" href="{{ route('home') }}#webinars">Webinars</a>
            <button class="button button-outline button-small" type="button" disabled>Ser instructor</button>
            <button type="button" disabled>Iniciar sesión</button>
            <button type="button" disabled>Registrarse</button>
        </nav>
    </header>

    <main>
        <section class="hero-section">
            <div class="hero-glow hero-glow-one"></div><div class="hero-glow hero-glow-two"></div>
            <div class="container hero-grid">
                <div class="hero-copy">
                    <div class="eyebrow"><span class="eyebrow-dot"></span> ESCUELA DE FORMACIÓN CIUDADANA</div>
                    <h1>Domina las habilidades del <span class="text-gradient">futuro digital</span></h1>
                    <p class="hero-tagline">Aprende hoy. Transforma la democracia.</p>
                    <p class="hero-lead">Desarrolla habilidades para construir instituciones íntegras y una ciudadanía más informada. Formación práctica, abierta y a tu ritmo.</p>
                    <div class="hero-actions">
                        <a class="button button-primary button-large" href="#cursos">Explorar cursos <span aria-hidden="true">→</span></a>
                        <a class="text-link" href="#talleres">Conoce los talleres <span aria-hidden="true">↗</span></a>
                    </div>
                    <div class="social-proof">
                        <div class="avatar-stack" aria-hidden="true">
                            <img src="https://i.pravatar.cc/80?img=47" alt=""><img src="https://i.pravatar.cc/80?img=12" alt=""><img src="https://i.pravatar.cc/80?img=44" alt=""><span>+</span>
                        </div>
                        <div><strong>+50.000 alumnos activos</strong><span>Aprendizaje con impacto ciudadano</span></div>
                    </div>
                    <div class="hero-points">
                        <span><i>✓</i> 100% online y flexible</span><span><i>✓</i> Constancia digital</span><span><i>✓</i> Contenido actualizado</span>
                    </div>
                </div>
                <div class="hero-art" aria-label="Ilustración decorativa de aprendizaje y democracia">
                    <div class="orbit orbit-one"></div><div class="orbit orbit-two"></div>
                    <div class="hero-orb"><div class="orb-core"><span class="orb-logo"><img src="{{ asset('images/integridad-logo.png') }}" alt="Escudo de Escuela de Liderazgo"></span><span>APRENDER<br>PARA TRANSFORMAR</span></div></div>
                    <div class="floating-card floating-card-top"><span class="float-icon">✦</span><span><strong>Ideas que inspiran</strong><small>Conocimiento compartido</small></span></div>
                    <div class="floating-card floating-card-bottom"><span class="float-check">✓</span><span><strong>Aprendizaje flexible</strong><small>A tu propio ritmo</small></span></div>
                    <span class="art-spark spark-one">✦</span><span class="art-spark spark-two">✧</span>
                </div>
            </div>
        </section>

        <section class="benefits-section section-pad">
            <div class="container">
                <div class="section-heading centered">
                    <span class="section-kicker">VENTAJAS EXCLUSIVAS</span>
                    <h2>Aprender también es <span class="text-gradient">participar.</span></h2>
                    <p>Formación diseñada para que el conocimiento se convierta en acción.</p>
                </div>
                <div class="benefit-grid">
                    <article class="benefit-card"><div class="benefit-icon icon-blue">◷</div><h3>Aprende a tu ritmo</h3><p>Accede a contenidos desde cualquier lugar y organiza tu aprendizaje con flexibilidad.</p><span class="benefit-pill">DISPONIBLE 24/7</span></article>
                    <article class="benefit-card"><div class="benefit-icon icon-blue-alt">✳</div><h3>Constancia de participación</h3><p>Reconoce tu dedicación con una constancia digital al completar las actividades.</p><span class="benefit-pill">FORMACIÓN VERIFICABLE</span></article>
                    <article class="benefit-card"><div class="benefit-icon icon-teal">⌘</div><h3>Proyectos con propósito</h3><p>Conecta conceptos con ejercicios y retos inspirados en situaciones reales.</p><span class="benefit-pill">100% APLICABLE</span></article>
                </div>
            </div>
        </section>

        <section class="content-section section-pad" id="talleres">
            <div class="container">
                <div class="section-heading section-heading-row">
                    <div><span class="section-kicker">APRENDE EN COMUNIDAD</span><h2>Talleres <span class="text-gradient">en vivo</span></h2><p>Sesiones gratuitas por Zoom con especialistas. Reserva tu lugar y participa en directo.</p></div>
                    <a class="text-link desktop-link" href="#talleres">Ver calendario completo <span aria-hidden="true">→</span></a>
                </div>
                <div class="filter-row" role="group" aria-label="Filtrar talleres por categoría">
                    @foreach (array_merge(['Todas'], $workshopCategories->all()) as $category)
                        <button class="filter-chip {{ $loop->first ? 'active' : '' }}" type="button" data-filter-control="workshops" data-filter-category="{{ $category === 'Todas' ? '*' : $category }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $category }}</button>
                    @endforeach
                </div>
                @if ($workshops->isNotEmpty())
                    <div class="card-grid" data-filter-list="workshops">@foreach ($workshops as $workshop)<x-learning-card :item="$workshop" type="workshop" />@endforeach</div>
                    <p class="empty-state" data-filter-empty="workshops" hidden>No encontramos talleres para esta categoría.</p>
                @else
                    <p class="empty-state">No encontramos talleres para esta búsqueda. Prueba otra categoría.</p>
                @endif
            </div>
        </section>

        <section class="content-section section-pad section-muted" id="webinars">
            <div class="container">
                <div class="section-heading section-heading-row">
                    <div><span class="section-kicker">REVIVE LAS CONVERSACIONES</span><h2>Webinars <span class="text-gradient">realizados</span></h2><p>Ideas y experiencias de especialistas, disponibles para ver cuando quieras.</p></div>
                    <span class="recorded-note"><span class="record-dot"></span> GRABACIONES DISPONIBLES</span>
                </div>
                @if ($webinars->isNotEmpty())
                    <div class="webinar-grid">@foreach ($webinars as $webinar)<x-webinar-card :item="$webinar" />@endforeach</div>
                @else
                    <p class="empty-state">No encontramos webinars para esta búsqueda. Prueba otra categoría.</p>
                @endif
            </div>
        </section>

        <section class="content-section section-pad" id="cursos">
            <div class="container">
                <div class="section-heading section-heading-row">
                    <div><span class="section-kicker">CATÁLOGO DE FORMACIÓN</span><h2>Cursos <span class="text-gradient">especializados</span></h2><p>Profundiza en los temas que impulsan una sociedad más íntegra y participativa.</p></div>
                    <span class="course-count"><strong data-filter-count="courses" aria-live="polite">{{ $courses->count() }}</strong> cursos disponibles</span>
                </div>
                <div class="filter-row" role="group" aria-label="Filtrar cursos por categoría">
                    @foreach (array_merge(['Todas'], $courseCategories->all()) as $category)
                        <button class="filter-chip {{ $loop->first ? 'active' : '' }}" type="button" data-filter-control="courses" data-filter-category="{{ $category === 'Todas' ? '*' : $category }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $category }}</button>
                    @endforeach
                </div>
                @if ($courses->isNotEmpty())
                    <div class="card-grid" data-filter-list="courses">@foreach ($courses as $course)<x-learning-card :item="$course" type="course" />@endforeach</div>
                    <p class="empty-state" data-filter-empty="courses" hidden>No encontramos cursos para esta categoría.</p>
                @else
                    <p class="empty-state">No encontramos cursos para esta búsqueda. Prueba otra categoría.</p>
                @endif
            </div>
        </section>

        <section class="promo-section" id="instructor">
            <div class="container promo-inner">
                <div class="promo-content"><span class="promo-badge"><span>✦</span> INSCRIPCIONES ABIERTAS · 50% DE BECA</span><h2>Tu futuro profesional<br>empieza <span>hoy.</span></h2><p>Explora nuevas herramientas para fortalecer la democracia, promover la integridad y aportar a tu comunidad.</p><a class="button button-light button-large" href="#cursos">Ir a cursos <span aria-hidden="true">→</span></a></div>
                <div class="promo-art" aria-hidden="true"><div class="promo-ring"></div><div class="promo-certificate"><span>✦</span><strong>APRENDER<br>CON PROPÓSITO</strong><small>ESCUELA DE LIDERAZGO</small></div><i class="promo-star">✦</i></div>
            </div>
        </section>
    </main>

    <footer class="site-footer" id="contacto">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('images/integridad-logo.png') }}" alt=""><span class="brand-name">Escuela de<br><strong>Liderazgo</strong></span></a>
                <p>Aprendizaje para una ciudadanía informada y una democracia íntegra.</p>
                <a class="footer-contact" href="mailto:hola@integridad.pe">hola@integridad.pe</a><span class="footer-contact">Lima, Perú</span>
            </div>
            <div><h3>CATEGORÍAS</h3><a href="#talleres">Gobierno y políticas públicas</a><a href="#cursos">Derecho y ciencias políticas</a><a href="#cursos">Inteligencia artificial</a><a href="#cursos">Liderazgo y ciudadanía</a></div>
            <div><h3>ESPECIALIDADES</h3><a href="#cursos">Integridad pública</a><a href="#cursos">Ciudadanía democrática</a><a href="#cursos">Innovación responsable</a><a href="#webinars">Webinars y conversatorios</a></div>
            <div class="footer-accreditation"><h3>APRENDIZAJE Y CONSTANCIAS</h3><div class="verification-card"><div class="qr-placeholder" aria-hidden="true"><span></span><span></span><span></span><span></span><i></i></div><div><strong>Constancia digital</strong><small>Verificación de participación</small></div></div><div class="footer-year"><span>✦</span><div><strong>Formación ciudadana</strong><small>Programas y contenidos 2026</small></div></div><small class="disclaimer">La constancia acredita participación; no equivale a un título oficial.</small></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} Escuela de Liderazgo. Todos los derechos reservados.</span><a href="mailto:hola@integridad.pe?subject=Responsabilidad%20social">Responsabilidad social</a><div><a href="mailto:hola@integridad.pe?subject=T%C3%A9rminos%20de%20servicio">Términos de servicio</a><a href="mailto:hola@integridad.pe?subject=Privacidad">Privacidad</a><a href="mailto:hola@integridad.pe?subject=Libro%20de%20reclamaciones">Libro de reclamaciones</a></div><a class="back-top" href="#inicio" aria-label="Volver arriba">↑</a></div>
    </footer>

    <dialog class="video-dialog" aria-label="Reproductor de webinar">
        <div class="video-dialog-header"><strong class="video-dialog-title"></strong><button class="video-close" type="button" aria-label="Cerrar video">×</button></div>
        <div class="video-frame"></div>
    </dialog>

    <dialog class="certificate-dialog" aria-labelledby="certificate-dialog-title">
        <div class="certificate-dialog-header">
            <div>
                <span class="section-kicker">SIMULACIÓN</span>
                <h2 id="certificate-dialog-title">Generar certificado</h2>
            </div>
            <button class="video-close certificate-close" type="button" aria-label="Cerrar">×</button>
        </div>
        <form class="certificate-form" action="{{ route('certificates.simulation') }}" method="POST">
            @csrf
            <input type="hidden" name="course_title">
            <p class="certificate-course-context">Curso: <strong class="certificate-course-name"></strong></p>
            <label for="certificate-recipient">Nombre de la persona</label>
            <input id="certificate-recipient" name="recipient" type="text" maxlength="120" autocomplete="name" required>
            <label for="certificate-reason">Motivo del certificado</label>
            <textarea id="certificate-reason" name="reason" rows="4" maxlength="400" required></textarea>
            <p class="certificate-disclaimer">Esta es una simulación. El certificado no tiene validez oficial.</p>
            <p class="certificate-download-status" role="status" aria-live="polite" hidden></p>
            <div class="certificate-form-actions">
                <button class="button button-outline certificate-cancel" type="button">Cancelar</button>
                <button class="button button-primary certificate-submit" type="submit">Generar vista previa</button>
            </div>
        </form>
        <section class="certificate-result" aria-live="polite" hidden>
            <p class="certificate-success">Revisa la vista previa. Cuando esté lista, puedes descargar el certificado.</p>
            <iframe class="certificate-preview-frame" title="Vista previa del certificado PDF"></iframe>
            <div class="certificate-result-actions">
                <button class="button button-outline certificate-edit" type="button">Editar datos</button>
                <button class="button button-primary certificate-download" type="button">Descargar certificado PDF</button>
            </div>
            <p class="certificate-disclaimer">Documento de simulación, sin validez oficial.</p>
        </section>
    </dialog>
</body>
</html>
