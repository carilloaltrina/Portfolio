@props(['screenshots', 'category'])

<div class="project-carousel" data-project-carousel role="region" aria-roledescription="carousel" aria-label="Project screenshots" tabindex="0">
    <div class="project-carousel-viewport">
        <div class="project-media-grid project-carousel-track" data-carousel-track>
            @foreach ($screenshots as $screenshot)
                <button class="project-image-tile project-carousel-slide" type="button" data-carousel-slide data-project-card data-project-category="{{ $category }}" aria-label="Image {{ $loop->iteration }} of {{ $loop->count }}">
                    <img
                        src="{{ $screenshot['url'] }}"
                        alt="{{ $screenshot['alt'] }}"
                        width="{{ $screenshot['width'] }}"
                        height="{{ $screenshot['height'] }}"
                        loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                        decoding="async"
                    >
                </button>
            @endforeach
        </div>
    </div>
    <div class="project-carousel-controls">
        <button class="project-carousel-button" type="button" data-carousel-prev aria-label="Previous image" disabled>&larr;</button>
        <span class="project-carousel-status" data-carousel-status aria-live="polite">1-{{ min(3, count($screenshots)) }} / {{ count($screenshots) }}</span>
        <button class="project-carousel-button" type="button" data-carousel-next aria-label="Next image">&rarr;</button>
    </div>
</div>
