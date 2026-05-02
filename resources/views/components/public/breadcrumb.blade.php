@props(['items' => []])

<nav class="mx-auto max-w-7xl px-4 pt-6 text-sm text-slate-500" aria-label="Breadcrumb">
    <a href="{{ route('home') }}" class="font-semibold text-teal-700">Beranda</a>
    @foreach($items as $label => $url)
        <span class="mx-2">/</span>
        @if($url)
            <a href="{{ $url }}" class="hover:text-teal-700">{{ $label }}</a>
        @else
            <span>{{ $label }}</span>
        @endif
    @endforeach
</nav>
