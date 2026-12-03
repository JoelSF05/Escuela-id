@props(['item', 'type'])

<article
    class="learning-card {{ $type === 'course' ? 'course-card' : '' }}"
    @if ($type === 'workshop' || $type === 'course')
        data-filter-card="{{ $type === 'workshop' ? 'workshops' : 'courses' }}"
        data-filter-category="{{ $item->category }}"
    @endif
>
    <div class="card-image">
        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
        @if ($type === 'workshop')
            <span class="image-label"><span class="live-dot"></span> EN VIVO · ZOOM</span>
        @elseif ($type === 'webinar')
            <span class="image-label">{{ $item->badge }} · GRABACIÓN</span>
        @else
            <span class="image-label">{{ $item->badge }}</span>
        @endif
    </div>

    <div class="card-content">
        <div class="card-meta">
            <span class="category-label">{{ $item->category }}</span>
            @if ($type === 'course' && $item->level)
                <span class="level-label">{{ $item->level }}</span>
            @elseif ($type === 'workshop')
                <span class="level-label">{{ $item->duration_minutes }} min</span>
            @elseif ($type === 'webinar')
                <span class="level-label">{{ $item->duration_minutes }} min</span>
            @endif
        </div>

        <h3>{{ $item->title }}</h3>
        <p class="card-description">{{ $item->description }}</p>

        <div class="instructor">
            <img src="{{ $item->instructor_avatar }}" alt="" loading="lazy">
            <div>
                <strong>{{ $item->instructor_name }}</strong>
                <span>{{ $item->instructor_role }}</span>
            </div>
        </div>

        @if ($type === 'workshop')
            <div class="event-details">
                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
                    {{ $item->starts_at?->locale('es')->translatedFormat('d M Y') }}
                </span>
                <span>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    {{ $item->starts_at?->timezone('America/Lima')->format('H:i') }} · Hora Perú
                </span>
            </div>
            <div class="card-bottom workshop-bottom">
                <span class="seat-count">{{ number_format($item->enrolled_count) }} inscritos · {{ max(0, ($item->capacity ?? 0) - $item->enrolled_count) }} cupos libres</span>
                <a class="button button-small button-primary" href="mailto:hola@integridad.pe?subject={{ rawurlencode('Inscripción: '.$item->title) }}">Inscripción gratuita <span aria-hidden="true">→</span></a>
            </div>
        @elseif ($type === 'webinar')
            <div class="card-bottom">
                <span class="seat-count">{{ number_format($item->enrolled_count) }} reproducciones</span>
                <button class="button button-small button-outline js-play-video" type="button" data-video-url="{{ $item->video_url }}" data-video-title="{{ $item->title }}">Ver grabación <span aria-hidden="true">▶</span></button>
            </div>
        @else
            <div class="course-info">
                <span>{{ $item->duration_hours }} horas</span>
                <span class="rating"><span aria-hidden="true">★</span> {{ number_format((float) $item->rating, 1) }}</span>
            </div>
            <div class="card-bottom course-bottom">
                <span class="membership-label">Con Membresía <strong>ID</strong></span>
                <div class="course-actions">
                    <a class="button button-small button-primary" href="mailto:hola@integridad.pe?subject={{ rawurlencode('Información del curso: '.$item->title) }}">Ver curso <span aria-hidden="true">→</span></a>
                    <button class="button button-small button-outline js-simulate-certificate" type="button" data-course-title="{{ $item->title }}" data-course-category="{{ $item->category }}">Simular certificado</button>
                </div>
            </div>
        @endif
    </div>
</article>
