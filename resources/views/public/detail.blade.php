@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="[($item instanceof \App\Models\Post ? 'Berita' : 'Pengumuman') => $item instanceof \App\Models\Post ? route('posts.index') : route('announcements.index'), $item->title => null]" />
<article class="mx-auto max-w-4xl px-4 py-10">
    <div class="overflow-hidden rounded-lg bg-white shadow-sm">
        @if(isset($item->featured_image))
            <x-public.image :src="$item->featured_image" :alt="$item->title" type="post" class="h-72 w-full object-cover" />
        @endif
        <div class="p-6 md:p-8">
            <p class="text-sm font-bold text-teal-700">{{ optional($item->published_at)->format('d M Y') }}</p>
            <h1 class="mt-3 text-3xl font-black leading-tight text-slate-950">{{ $item->title }}</h1>
            @if($item instanceof \App\Models\Post)
                <div class="mt-5 flex flex-wrap gap-2">
                    <a class="rounded-md bg-slate-100 px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-200" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener">Bagikan Facebook</a>
                    <a class="rounded-md bg-slate-100 px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-200" href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($item->title) }}" target="_blank" rel="noopener">Bagikan X</a>
                    <a class="rounded-md bg-slate-100 px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-200" href="https://wa.me/?text={{ urlencode($item->title . ' ' . url()->current()) }}" target="_blank" rel="noopener">Bagikan WhatsApp</a>
                </div>
            @endif
            <div class="prose mt-6 max-w-none">{!! $item->content ?? $item->description ?? '' !!}</div>
            @if(isset($item->attachment) && $item->attachment)
                <a class="mt-6 inline-flex rounded-md bg-teal-700 px-4 py-2 text-sm font-bold text-white" href="{{ Storage::disk('public')->url($item->attachment) }}">Unduh lampiran</a>
            @endif
        </div>
    </div>
</article>

@if(($relatedPosts ?? collect())->isNotEmpty())
    <section class="mx-auto max-w-7xl px-4 py-8">
        <x-public.section-header eyebrow="Berita Terkait" title="Baca juga" />
        <div class="grid gap-5 md:grid-cols-3">
            @foreach($relatedPosts as $post)
                <x-public.post-card :post="$post" />
            @endforeach
        </div>
    </section>
@endif
@endsection
