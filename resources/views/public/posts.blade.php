@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="['Berita' => null]" />
<section class="mx-auto max-w-7xl px-4 py-10">
    <x-public.section-header eyebrow="Berita" title="Berita Sekolah" description="Artikel, dokumentasi kegiatan, dan publikasi resmi sekolah." />
    <livewire:post-search />
</section>
@endsection
