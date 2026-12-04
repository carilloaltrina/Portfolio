@props(['screenshots', 'category'])

<div class="project-carousel" data-project-carousel role="group" aria-roledescription="carousel" aria-label="Project screenshots">
    <div class="project-carousel-viewport">
        <div class="project-media-grid project-carousel-track" data-carousel-track>
            @foreach ($screenshots as $screenshot)
                <figure class="project-image-tile" data-carousel-slide data-project-card data-project-category="{{ $category }}" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}">
                    <a href="{{ $screenshot['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Open full-size screenshot: {{ $screenshot['caption'] }}">
                        <img
                            src="{{ $screenshot['url'] }}"
                            alt="{{ $screenshot['alt'] }}"
                            width="{{ $screenshot['width'] }}"
                            height="{{ $screenshot['height'] }}"
                            loading="lazy"
                            decoding="async"
                        >
                    </a>
                    <figcaption>{{ $screenshot['caption'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
    <div class="project-carousel-controls">
        <button class="project-carousel-button" type="button" data-carousel-prev aria-label="Previous image" disabled>&larr;</button>
        <span class="project-carousel-status" data-carousel-status aria-live="polite">1 / {{ count($screenshots) }}</span>
        <button class="project-carousel-button" type="button" data-carousel-next aria-label="Next image">&rarr;</button>
    </div>
</div>
