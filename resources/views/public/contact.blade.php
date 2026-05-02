@extends('layouts.public')

@section('content')
@php
    use App\Support\Site;
@endphp
<x-public.breadcrumb :items="['Kontak' => null]" />
<section class="mx-auto max-w-7xl px-4 py-10">
    <x-public.section-header eyebrow="Kontak" title="Hubungi Kami" description="Kirim pesan kepada sekolah atau hubungi langsung melalui telepon, email, WhatsApp, dan lokasi peta." />

    <div class="grid gap-8 lg:grid-cols-[380px_1fr]">
        <aside class="grid gap-4">
            <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-extrabold text-slate-950">Informasi Kontak</h2>
                <div class="mt-4 grid gap-3 text-sm text-slate-600">
                    <p><span class="font-bold text-slate-900">Alamat:</span><br>{{ Site::get('address', 'Alamat sekolah belum diatur') }}</p>
                    <p><span class="font-bold text-slate-900">Telepon:</span><br>{{ Site::get('phone', '0274-000000') }}</p>
                    <p><span class="font-bold text-slate-900">Email:</span><br>{{ Site::get('email', 'info@school.test') }}</p>
                    <p><span class="font-bold text-slate-900">Jam operasional:</span><br>{{ Site::get('operational_hours', 'Senin-Jumat, 07.00-15.00') }}</p>
                </div>
                <a href="{{ Site::whatsappUrl() }}" target="_blank" rel="noopener" class="mt-5 inline-flex rounded-md bg-teal-700 px-4 py-2 text-sm font-bold text-white hover:bg-teal-800">Chat WhatsApp</a>
            </div>
            @if(Site::get('maps_embed'))
                <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    {!! Site::get('maps_embed') !!}
                </div>
            @endif
        </aside>

        <form method="post" action="{{ route('contact.submit') }}" class="grid gap-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
            @if(session('status'))
                <div class="rounded-md bg-green-50 p-4 text-sm font-semibold text-green-800">{{ session('status') }}</div>
            @endif
            <div class="grid gap-4 md:grid-cols-2">
                <label class="grid gap-2 text-sm font-bold text-slate-700">Nama<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="name" value="{{ old('name') }}" required></label>
                <label class="grid gap-2 text-sm font-bold text-slate-700">Email<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="email" type="email" value="{{ old('email') }}" required></label>
            </div>
            <div class="grid gap-4 md:grid-cols-2">
                <label class="grid gap-2 text-sm font-bold text-slate-700">Nomor HP<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="phone" value="{{ old('phone') }}"></label>
                <label class="grid gap-2 text-sm font-bold text-slate-700">Subjek<input class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="subject" value="{{ old('subject') }}" required></label>
            </div>
            <label class="grid gap-2 text-sm font-bold text-slate-700">Pesan<textarea class="rounded-md border border-slate-300 px-4 py-3 font-normal" name="message" rows="7" required>{{ old('message') }}</textarea></label>
            @if($errors->any())
                <div class="rounded-md bg-red-50 p-4 text-sm font-semibold text-red-800">{{ $errors->first() }}</div>
            @endif
            <button class="rounded-md bg-teal-700 px-5 py-3 text-sm font-extrabold text-white hover:bg-teal-800">Kirim Pesan</button>
        </form>
    </div>
</section>
@endsection
