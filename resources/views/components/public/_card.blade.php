@props(['item', 'detailRoute' => null])
<article class="rounded-lg border bg-white p-5 shadow-sm">
    <h2 class="text-lg font-semibold">{{ $item->title ?? $item->name ?? $item->question ?? 'Item' }}</h2>
    @if(isset($item->excerpt) && $item->excerpt)
        <p class="mt-2 text-sm text-slate-600">{{ $item->excerpt }}</p>
    @elseif(isset($item->description) && $item->description)
        <p class="mt-2 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit(strip_tags($item->description), 140) }}</p>
    @elseif(isset($item->content) && $item->content)
        <p class="mt-2 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 140) }}</p>
    @endif
    @if($detailRoute && isset($item->slug))
        <a class="mt-4 inline-block text-sm font-semibold text-teal-700" href="{{ route($detailRoute, $item->slug) }}">Baca selengkapnya</a>
    @endif
</article>
