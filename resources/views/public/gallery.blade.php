@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="['Galeri' => null]" />
<section class="mx-auto max-w-7xl px-4 py-10">
    <x-public.section-header eyebrow="Galeri" title="Galeri Kegiatan" description="Dokumentasi kegiatan sekolah dalam bentuk album foto." />
    <livewire:gallery-browser />
</section>
@endsection
