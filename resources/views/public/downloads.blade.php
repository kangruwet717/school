@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="['Download' => null]" />
<section class="mx-auto max-w-7xl px-4 py-10">
    <x-public.section-header eyebrow="Download" title="Pusat Unduhan" description="Dokumen resmi sekolah seperti brosur, formulir, jadwal, surat edaran, dan file penting lainnya." />
    <livewire:download-browser />
</section>
@endsection
