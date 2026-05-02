@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="['Profil' => null]" />
<section class="mx-auto grid max-w-7xl gap-8 px-4 py-10 lg:grid-cols-[280px_1fr]">
    <aside class="h-fit rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <h2 class="px-3 text-sm font-extrabold uppercase text-slate-500">Profil Sekolah</h2>
        <div class="mt-3 grid gap-1">
            @foreach($items as $item)
                <a href="{{ route('profile', $item->slug) }}" class="rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-teal-700">{{ $item->title }}</a>
            @endforeach
        </div>
    </aside>
    <article class="overflow-hidden rounded-lg bg-white shadow-sm">
        @if($page?->featured_image)
            <x-public.image :src="$page->featured_image" :alt="$page->title" type="school" class="h-72 w-full object-cover" />
        @endif
        <div class="p-6 md:p-8">
            <p class="text-sm font-bold uppercase text-teal-700">Profil</p>
            <h1 class="mt-2 text-3xl font-black text-slate-950">{{ $page?->title ?? 'Profil Sekolah' }}</h1>
            <div class="prose mt-6 max-w-none">{!! $page?->content ?? 'Konten profil belum tersedia.' !!}</div>
        </div>
    </article>
</section>
@endsection
