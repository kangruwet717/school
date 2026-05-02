@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="['Prestasi' => null]" />
<section class="mx-auto max-w-7xl px-4 py-10">
    <x-public.section-header eyebrow="Prestasi" title="Prestasi Sekolah" description="Pencapaian siswa, guru, dan sekolah dari berbagai tingkat." />
    <livewire:achievement-directory />
</section>
@endsection
