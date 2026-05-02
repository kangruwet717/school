@props(['src' => null, 'alt' => '', 'type' => 'school', 'class' => ''])

<img src="{{ \App\Support\Site::image($src, $type) }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->merge(['class' => $class]) }}>
