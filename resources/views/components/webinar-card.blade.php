@props(['item'])

@php
    $thumbnail = $item->youtube_id
        ? "https://i.ytimg.com/vi/{$item->youtube_id}/hqdefault.jpg"
        : null;
@endphp

<article class="webinar-poster">
    @if ($thumbnail)
        <img class="webinar-poster-image" src="{{ $thumbnail }}" alt="Miniatura del webinar: {{ $item->title }}" loading="lazy">
    @else
        <div class="webinar-thumbnail-placeholder" role="img" aria-label="Miniatura del webinar no disponible"></div>
    @endif
    <div class="webinar-poster-content">
        <div class="webinar-poster-footer">
            <button
                class="webinar-play js-play-video"
                type="button"
                data-video-id="{{ $item->youtube_id }}"
                data-video-title="{{ $item->title }}"
            >
                Ver webinar <span aria-hidden="true">▶</span>
            </button>
        </div>
    </div>
</article>
