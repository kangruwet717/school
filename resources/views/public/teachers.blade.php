@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="['Guru dan Staf' => null]" />
<section class="mx-auto max-w-7xl px-4 py-10">
    <x-public.section-header eyebrow="Tenaga Pendidik" title="Guru dan Staf" description="Daftar guru, staf, dan pimpinan sekolah yang aktif." />
    <livewire:teacher-directory />
</section>
@endsection
