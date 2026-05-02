@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="[$title => null]" />
<section class="mx-auto max-w-7xl px-4 py-10">
    <x-public.section-header :title="$title" description="Informasi resmi yang tersimpan dan dipublikasikan dari admin panel." />
    <div class="grid gap-5 md:grid-cols-3">
        @forelse($items as $item)
            @if($title === 'Pengumuman')
                <x-public.announcement-card :announcement="$item" />
            @elseif($title === 'Agenda')
                <x-public.event-item :event="$item" />
            @elseif($title === 'Ekstrakurikuler')
                <x-public.program-card :item="$item" type="activity" />
            @elseif($title === 'Fasilitas')
                <x-public.program-card :item="$item" type="facility" />
            @else
                <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                    <h3 class="font-extrabold text-slate-950">{{ $item->title ?? $item->name }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ \App\Support\Site::excerpt($item->content ?? $item->description ?? '', 130) }}</p>
                    @if(isset($detailRoute) && isset($item->slug))
                        <a class="mt-4 inline-block text-sm font-bold text-teal-700" href="{{ route($detailRoute, $item->slug) }}">Baca selengkapnya</a>
                    @endif
                </article>
            @endif
        @empty
            <div class="md:col-span-3"><x-public.empty-state /></div>
        @endforelse
    </div>
    @if(method_exists($items, 'links'))
        <div class="mt-8">{{ $items->links() }}</div>
    @endif
</section>
@endsection
