@props(['screenshots', 'category'])

<div class="project-media-grid" aria-label="Project screenshots">
    @foreach ($screenshots as $screenshot)
        <figure class="project-image-tile" data-project-card data-project-category="{{ $category }}">
            <a href="{{ asset($screenshot['path']) }}" target="_blank" rel="noopener noreferrer" aria-label="Open full-size screenshot: {{ $screenshot['caption'] }}">
                <img
                    src="{{ asset($screenshot['path']) }}"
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
