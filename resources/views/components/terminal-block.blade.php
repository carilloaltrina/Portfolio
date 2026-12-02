@props(['filename' => 'terminal'])

<section {{ $attributes->merge(['class' => 'terminal-block']) }} aria-label="{{ $filename }}">
    <x-window-bar :filename="$filename" />
    <div class="terminal-content">
        {{ $slot }}
    </div>
</section>
