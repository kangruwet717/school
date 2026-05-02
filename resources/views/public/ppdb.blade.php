@extends('layouts.public')

@section('content')
@php
    use App\Support\Site;
@endphp
<x-public.breadcrumb :items="['PPDB' => null]" />
<section class="mx-auto max-w-7xl px-4 py-10">
    <div class="grid gap-8 rounded-lg bg-white p-6 shadow-sm md:grid-cols-[1fr_320px] md:p-8">
        <div>
            <p class="text-sm font-extrabold uppercase text-teal-700">Penerimaan Peserta Didik Baru</p>
            <h1 class="mt-2 text-4xl font-black leading-tight text-slate-950">{{ $ppdb?->headline ?? 'Informasi PPDB' }}</h1>
            <div class="prose mt-5 max-w-none">{!! $ppdb?->description ?? 'Informasi PPDB belum tersedia.' !!}</div>
            <div class="mt-7 flex flex-wrap gap-3">
                @if($ppdb?->brochure)
                    <a class="rounded-md bg-teal-700 px-5 py-3 text-sm font-extrabold text-white hover:bg-teal-800" href="{{ Storage::disk('public')->url($ppdb->brochure) }}">Download Brosur</a>
                @endif
                <a class="rounded-md border border-slate-300 px-5 py-3 text-sm font-extrabold text-slate-800 hover:border-teal-700 hover:text-teal-700" href="{{ Site::whatsappUrl('Halo, saya ingin bertanya tentang PPDB.') }}" target="_blank" rel="noopener">Chat Panitia</a>
            </div>
        </div>
        <aside class="rounded-lg bg-slate-50 p-5">
            <h2 class="font-extrabold text-slate-950">Kontak PPDB</h2>
            <div class="mt-4 grid gap-2 text-sm text-slate-600">
                <span>{{ $ppdb?->contact_name ?: 'Panitia PPDB' }}</span>
                <span>{{ $ppdb?->contact_phone ?: Site::get('whatsapp', '6281234567890') }}</span>
                <span>Tahun: {{ $ppdb?->year ?: date('Y') }}</span>
            </div>
        </aside>
    </div>
</section>

<section class="mx-auto grid max-w-7xl gap-6 px-4 py-8 md:grid-cols-3">
    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="font-extrabold text-slate-950">Jadwal</h2>
        <dl class="mt-4 grid gap-3 text-sm">
            @forelse((array) ($ppdb?->schedule ?? []) as $label => $value)
                <div><dt class="font-bold text-slate-900">{{ $label }}</dt><dd class="text-slate-600">{{ $value }}</dd></div>
            @empty
                <p class="text-slate-500">Jadwal akan diumumkan melalui admin panel.</p>
            @endforelse
        </dl>
    </div>
    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="font-extrabold text-slate-950">Syarat</h2>
        <ul class="mt-4 grid gap-2 text-sm text-slate-600">
            @forelse((array) ($ppdb?->requirements ?? []) as $item)
                <li>- {{ $item }}</li>
            @empty
                <li>Syarat pendaftaran belum tersedia.</li>
            @endforelse
        </ul>
    </div>
    <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="font-extrabold text-slate-950">Alur</h2>
        <ol class="mt-4 grid gap-2 text-sm text-slate-600">
            @forelse((array) ($ppdb?->steps ?? []) as $item)
                <li>{{ $loop->iteration }}. {{ $item }}</li>
            @empty
                <li>Alur pendaftaran belum tersedia.</li>
            @endforelse
        </ol>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-8">
    <div class="grid gap-8 rounded-lg border border-slate-200 bg-white p-6 shadow-sm lg:grid-cols-[0.8fr_1.2fr] lg:p-8">
        <div>
            <p class="text-sm font-extrabold uppercase text-teal-700">Form Minat</p>
            <h2 class="mt-2 text-2xl font-black text-slate-950">Tertarik mendaftar?</h2>
            <p class="mt-3 text-sm leading-6 text-slate-600">Isi data singkat agar panitia PPDB dapat menghubungi Anda. Form ini bukan seleksi otomatis, hanya kanal komunikasi awal.</p>
        </div>
        <form method="post" action="{{ route('ppdb.interest.submit') }}" class="grid gap-4">
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
            @if(session('ppdb_status'))
                <div class="rounded-md bg-green-50 p-4 text-sm font-semibold text-green-800">{{ session('ppdb_status') }}</div>
            @endif
            <div class="grid gap-4 md:grid-cols-2">
                <label class="grid gap-2 text-sm font-bold text-slate-700">Nama calon siswa<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="student_name" value="{{ old('student_name') }}" required></label>
                <label class="grid gap-2 text-sm font-bold text-slate-700">Nama orang tua/wali<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="parent_name" value="{{ old('parent_name') }}"></label>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <label class="grid gap-2 text-sm font-bold text-slate-700">Nomor WhatsApp<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="phone" value="{{ old('phone') }}" required></label>
                <label class="grid gap-2 text-sm font-bold text-slate-700">Email<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="email" type="email" value="{{ old('email') }}"></label>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <label class="grid gap-2 text-sm font-bold text-slate-700">Asal sekolah<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="origin_school" value="{{ old('origin_school') }}"></label>
                <label class="grid gap-2 text-sm font-bold text-slate-700">Peminatan/jurusan<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="intended_major" value="{{ old('intended_major') }}"></label>
            </div>
            <label class="grid gap-2 text-sm font-bold text-slate-700">Pesan<textarea class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="message" rows="4">{{ old('message') }}</textarea></label>
            @if($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm font-semibold text-red-800">{{ $errors->first() }}</div>
            @endif
            <button class="rounded-md bg-teal-700 px-5 py-3 text-sm font-extrabold text-white hover:bg-teal-800">Kirim Minat PPDB</button>
        </form>
    </div>
</section>

<section class="mx-auto max-w-4xl px-4 py-8">
    <x-public.section-header eyebrow="FAQ" title="Pertanyaan PPDB" />
    <div class="grid gap-3" x-data="{ open: 0 }">
        @forelse($faqs as $faq)
            <article class="rounded-lg border border-slate-200 bg-white shadow-sm">
                <button type="button" class="flex w-full items-center justify-between gap-4 p-5 text-left font-extrabold text-slate-950" x-on:click="open = open === {{ $loop->iteration }} ? 0 : {{ $loop->iteration }}">
                    <span>{{ $faq->question }}</span>
                    <span x-text="open === {{ $loop->iteration }} ? '-' : '+'"></span>
                </button>
                <div class="prose max-w-none px-5 pb-5" x-cloak x-show="open === {{ $loop->iteration }}" x-transition>{!! $faq->answer !!}</div>
            </article>
        @empty
            <x-public.empty-state title="FAQ belum tersedia" />
        @endforelse
    </div>
</section>
@endsection
