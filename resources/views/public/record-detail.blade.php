@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="[$title => $indexRoute, ($item->title ?? $item->name) => null]" />
<article class="mx-auto max-w-4xl px-4 py-10">
    <div class="overflow-hidden rounded-lg bg-white shadow-sm">
        <x-public.image :src="$item->{$imageField}" :alt="$item->title ?? $item->name" :type="$imageType" class="h-72 w-full object-cover" />
        <div class="p-6 md:p-8">
            <p class="text-sm font-bold uppercase text-teal-700">{{ $title }}</p>
            <h1 class="mt-2 text-3xl font-black leading-tight text-slate-950">{{ $item->title ?? $item->name }}</h1>
            <div class="mt-4 flex flex-wrap gap-2 text-sm">
                @isset($item->recipient_name)<span class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">{{ $item->recipient_name }}</span>@endisset
                @isset($item->level)<span class="rounded-full bg-blue-50 px-3 py-1 font-semibold text-blue-700">{{ ucfirst($item->level) }}</span>@endisset
                @isset($item->category)<span class="rounded-full bg-teal-50 px-3 py-1 font-semibold text-teal-700">{{ $item->category }}</span>@endisset
                @isset($item->coach_name)<span class="rounded-full bg-teal-50 px-3 py-1 font-semibold text-teal-700">Pembina: {{ $item->coach_name }}</span>@endisset
                @isset($item->schedule)<span class="rounded-full bg-slate-100 px-3 py-1 font-semibold text-slate-700">{{ $item->schedule }}</span>@endisset
            </div>
            <div class="prose mt-6 max-w-none">{!! $item->description ?? 'Deskripsi belum tersedia.' !!}</div>
        </div>
    </div>
</article>
@endsection
