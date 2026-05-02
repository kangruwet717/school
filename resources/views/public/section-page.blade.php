@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="[$title => null]" />
<section class="mx-auto grid max-w-7xl gap-8 px-4 py-10 lg:grid-cols-[300px_1fr]">
    <aside class="h-fit rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
        <h2 class="px-3 text-sm font-extrabold uppercase text-slate-500">{{ $title }}</h2>
        <div class="mt-3 grid gap-1">
            @forelse($items as $item)
                <a href="{{ route($routeName, $item->slug) }}" class="rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-teal-700">{{ $item->title }}</a>
            @empty
                <p class="px-3 py-2 text-sm text-slate-500">Belum ada subhalaman.</p>
            @endforelse
        </div>
        @if($title === 'Kesiswaan')
            <div class="mt-4 border-t pt-4">
                <a href="{{ route('extracurriculars.index') }}" class="block rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Ekstrakurikuler</a>
                <a href="{{ route('achievements.index') }}" class="block rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Prestasi Siswa</a>
            </div>
        @endif
    </aside>

    <article class="overflow-hidden rounded-lg bg-white shadow-sm">
        @if($page?->featured_image)
            <x-public.image :src="$page->featured_image" :alt="$page->title" type="school" class="h-72 w-full object-cover" />
        @endif
        <div class="p-6 md:p-8">
            <p class="text-sm font-bold uppercase text-teal-700">{{ $eyebrow }}</p>
            <h1 class="mt-2 text-3xl font-black text-slate-950">{{ $page?->title ?? $title }}</h1>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">{{ $description }}</p>
            <div class="prose mt-6 max-w-none">{!! $page?->content ?? 'Konten belum tersedia. Admin dapat mengubah halaman ini melalui menu Halaman.' !!}</div>
        </div>
    </article>
</section>
@endsection
