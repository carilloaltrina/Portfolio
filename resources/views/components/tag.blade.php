@props(['variant' => 'default'])

<span {{ $attributes->merge(['class' => 'code-tag code-tag-'.$variant]) }}>
    {{ $slot }}
</span>
