@extends('layouts.public')

@section('content')
<x-public.breadcrumb :items="['Alumni' => null]" />
<section class="mx-auto max-w-7xl px-4 py-10">
    <x-public.section-header eyebrow="Alumni" title="Pendataan Alumni" description="Alumni dapat mengirim data untuk membantu sekolah membangun komunikasi dan jejaring lulusan." />

    <div class="grid gap-8 lg:grid-cols-[1fr_1.2fr]">
        <article class="h-fit rounded-lg border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            <h2 class="text-2xl font-black text-slate-950">{{ $alumniPage?->title ?? 'Informasi Alumni' }}</h2>
            <div class="prose mt-5 max-w-none">
                {!! $alumniPage?->content ?? 'Halaman ini disediakan untuk pendataan alumni. Data yang dikirim tidak ditampilkan ke publik tanpa persetujuan.' !!}
            </div>
            <div class="mt-6 rounded-lg bg-teal-50 p-5 text-sm leading-6 text-teal-900">
                Data alumni akan tersimpan di dashboard admin sekolah dan digunakan untuk komunikasi kegiatan alumni.
            </div>
        </article>

        <form method="post" action="{{ route('alumni.submit') }}" class="grid gap-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
            @if(session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm font-semibold text-green-800">{{ session('status') }}</div>
            @endif
            <div class="grid gap-4 md:grid-cols-2">
                <label class="grid gap-2 text-sm font-bold text-slate-700">Nama lengkap<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="name" value="{{ old('name') }}" required></label>
                <label class="grid gap-2 text-sm font-bold text-slate-700">Tahun lulus<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="graduation_year" type="number" min="1950" max="{{ date('Y') + 1 }}" value="{{ old('graduation_year') }}"></label>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <label class="grid gap-2 text-sm font-bold text-slate-700">Jurusan/Kelas<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="class_name" value="{{ old('class_name') }}"></label>
                <label class="grid gap-2 text-sm font-bold text-slate-700">Email<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="email" type="email" value="{{ old('email') }}"></label>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <label class="grid gap-2 text-sm font-bold text-slate-700">Nomor WhatsApp<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="phone" value="{{ old('phone') }}"></label>
                <label class="grid gap-2 text-sm font-bold text-slate-700">Aktivitas saat ini<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="current_activity" value="{{ old('current_activity') }}"></label>
            </div>
            <label class="grid gap-2 text-sm font-bold text-slate-700">Pesan<textarea class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="message" rows="5">{{ old('message') }}</textarea></label>
            @if($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm font-semibold text-red-800">{{ $errors->first() }}</div>
            @endif
            <button class="rounded-md bg-teal-700 px-5 py-3 text-sm font-extrabold text-white hover:bg-teal-800">Kirim Data Alumni</button>
        </form>
    </div>
</section>
@endsection
