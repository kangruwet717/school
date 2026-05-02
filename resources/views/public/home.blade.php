@extends('layouts.public')

@section('content')
@php
    use App\Support\Site;

    $schoolName = Site::get('school_name', 'SMA Negeri Contoh');
    $address = Site::get('address', 'Alamat sekolah belum diatur');
    $heroSummary = Site::get('school_tagline', 'Membentuk generasi berkarakter, berprestasi, dan siap menghadapi masa depan.');
    $welcomeTitle = $welcomePage?->title ?: 'Sambutan Kepala Sekolah';
    $welcomeText = $welcomePage
        ? Site::excerpt($welcomePage->content, 330)
        : 'Selamat datang di website resmi sekolah. Media ini menjadi pusat informasi pendidikan, kegiatan siswa, prestasi, dan layanan sekolah untuk peserta didik, orang tua, alumni, serta masyarakat.';
@endphp

<section class="relative min-h-screen overflow-hidden bg-slate-950 text-white">
    <x-public.image :src="Site::get('hero_image')" alt="Gedung {{ $schoolName }}" type="school" class="absolute inset-0 h-full w-full object-cover opacity-75" />
    <div class="absolute inset-0 bg-gradient-to-b from-slate-950/45 via-slate-950/20 to-slate-950/55"></div>
    <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col justify-center px-4 pb-20 pt-32 text-center">
        <p class="hero-rise text-sm font-extrabold uppercase tracking-[0.24em] text-amber-300">Website Resmi Sekolah</p>
        <h1 class="hero-rise hero-rise-delay-1 mx-auto mt-5 max-w-5xl text-4xl font-black leading-tight drop-shadow md:text-6xl">{{ $schoolName }}</h1>
        <p class="hero-rise hero-rise-delay-2 mx-auto mt-5 max-w-3xl text-base font-medium leading-7 text-white/90 md:text-lg">{{ $heroSummary }}</p>

        <form action="{{ route('posts.index') }}" method="get" class="hero-rise hero-rise-delay-3 mx-auto mt-10 flex w-full max-w-4xl overflow-hidden rounded-full bg-white p-2 shadow-2xl">
            <label class="sr-only" for="home-search">Cari informasi sekolah</label>
            <input id="home-search" name="q" type="search" class="min-w-0 flex-1 rounded-full px-5 py-4 text-sm text-slate-900 outline-none md:px-7" placeholder="Apa yang ingin Anda cari?">
            <button class="rounded-full bg-amber-400 px-7 py-4 text-sm font-extrabold text-slate-950 hover:bg-amber-300 md:px-10">Cari</button>
        </form>

        <div class="hero-rise hero-rise-delay-3 mx-auto mt-8 grid w-full max-w-5xl gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('profile') }}" class="card-lift rounded-lg border border-white/25 bg-white/15 px-5 py-4 text-left backdrop-blur transition hover:bg-white/25">
                <span class="text-xs font-bold uppercase text-amber-200">Profil</span>
                <span class="mt-1 block text-sm font-extrabold">Tentang Sekolah</span>
            </a>
            <a href="{{ route('ppdb') }}" class="card-lift rounded-lg border border-white/25 bg-white/15 px-5 py-4 text-left backdrop-blur transition hover:bg-white/25">
                <span class="text-xs font-bold uppercase text-amber-200">PPDB</span>
                <span class="mt-1 block text-sm font-extrabold">Informasi Penerimaan</span>
            </a>
            <a href="{{ route('announcements.index') }}" class="card-lift rounded-lg border border-white/25 bg-white/15 px-5 py-4 text-left backdrop-blur transition hover:bg-white/25">
                <span class="text-xs font-bold uppercase text-amber-200">Info</span>
                <span class="mt-1 block text-sm font-extrabold">Pengumuman Terbaru</span>
            </a>
            <a href="{{ route('downloads.index') }}" class="card-lift rounded-lg border border-white/25 bg-white/15 px-5 py-4 text-left backdrop-blur transition hover:bg-white/25">
                <span class="text-xs font-bold uppercase text-amber-200">Dokumen</span>
                <span class="mt-1 block text-sm font-extrabold">Unduhan Publik</span>
            </a>
        </div>
    </div>
</section>

<section class="border-b border-slate-200 bg-white" data-reveal>
    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-8 md:grid-cols-3">
        <div class="card-lift rounded-lg bg-teal-700 p-6 text-white">
            <p class="text-xs font-bold uppercase tracking-wide text-teal-100">Alamat Sekolah</p>
            <p class="mt-2 text-sm font-semibold leading-6">{{ $address }}</p>
        </div>
        <a href="{{ route('events.index') }}" class="card-lift rounded-lg border border-slate-200 p-6 transition hover:border-teal-300 hover:bg-teal-50">
            <p class="text-xs font-bold uppercase text-teal-700">Agenda Terdekat</p>
            <p class="mt-2 text-2xl font-black text-slate-950">{{ $events->count() }}</p>
            <p class="text-sm text-slate-500">agenda sekolah terjadwal</p>
        </a>
        <a href="{{ route('achievements.index') }}" class="card-lift rounded-lg border border-slate-200 p-6 transition hover:border-teal-300 hover:bg-teal-50">
            <p class="text-xs font-bold uppercase text-teal-700">Prestasi</p>
            <p class="mt-2 text-2xl font-black text-slate-950">{{ $achievements->count() }}</p>
            <p class="text-sm text-slate-500">prestasi terbaru ditampilkan</p>
        </a>
    </div>
</section>

<section class="mx-auto grid max-w-7xl gap-8 px-4 py-14 lg:grid-cols-[1.15fr_0.85fr]" data-reveal>
    <div>
        <x-public.section-header eyebrow="Profil Sekolah" :title="$welcomeTitle" />
        <div class="card-lift grid gap-6 rounded-lg border border-slate-200 bg-white p-6 shadow-sm md:grid-cols-[220px_1fr]">
            <x-public.image :src="$welcomePage?->featured_image" :alt="$welcomeTitle" type="school" class="h-64 w-full rounded-md object-cover md:h-full" />
            <div>
                <p class="text-sm leading-7 text-slate-600">{{ $welcomeText }}</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('profile', $welcomePage?->slug ?: null) }}" class="rounded-md bg-teal-700 px-5 py-3 text-sm font-bold text-white hover:bg-teal-800">Baca Profil</a>
                    <a href="{{ route('teachers.index') }}" class="rounded-md border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:border-teal-400 hover:text-teal-700">Guru dan Staf</a>
                </div>
            </div>
        </div>
    </div>

    <div>
        <x-public.section-header eyebrow="Informasi" title="Pengumuman" />
        <div class="card-lift rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <div class="grid gap-4">
                @forelse($announcements as $announcement)
                    <a href="{{ route('announcements.show', $announcement->slug) }}" class="block border-b border-slate-100 pb-4 last:border-0 last:pb-0">
                        <span class="inline-flex rounded-full bg-amber-100 px-2 py-1 text-xs font-bold text-amber-800">{{ $announcement->is_important ? 'Penting' : optional($announcement->published_at)->format('d M Y') }}</span>
                        <span class="mt-2 block font-extrabold text-slate-950">{{ $announcement->title }}</span>
                        <span class="mt-1 block text-sm leading-6 text-slate-600">{{ Site::excerpt($announcement->content, 105) }}</span>
                    </a>
                @empty
                    <x-public.empty-state title="Belum ada pengumuman" />
                @endforelse
            </div>
            <a href="{{ route('announcements.index') }}" class="mt-5 inline-flex text-sm font-bold text-teal-700">Lihat semua pengumuman</a>
        </div>
    </div>
</section>

<section class="bg-slate-50" data-reveal>
    <div class="mx-auto max-w-7xl px-4 py-14">
        <x-public.section-header
            eyebrow="Berita"
            title="Kabar Terbaru Sekolah"
            description="Aktivitas, prestasi, dan informasi terbaru dari lingkungan sekolah."
        />
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                <x-public.post-card :post="$post" />
            @empty
                <x-public.empty-state title="Belum ada berita" />
            @endforelse
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('posts.index') }}" class="rounded-md bg-teal-700 px-6 py-3 text-sm font-bold text-white hover:bg-teal-800">Lihat Semua Berita</a>
        </div>
    </div>
</section>

<section class="mx-auto grid max-w-7xl gap-8 px-4 py-14 lg:grid-cols-2" data-reveal>
    <div>
        <x-public.section-header eyebrow="Agenda" title="Agenda Sekolah" />
        <div class="grid gap-4">
            @forelse($events as $event)
                <x-public.event-item :event="$event" />
            @empty
                <x-public.empty-state title="Belum ada agenda" />
            @endforelse
        </div>
    </div>
    <div>
        <x-public.section-header eyebrow="Prestasi" title="Prestasi Siswa dan Sekolah" />
        <div class="grid gap-4 sm:grid-cols-2">
            @forelse($achievements as $achievement)
                <x-public.achievement-card :achievement="$achievement" />
            @empty
                <x-public.empty-state title="Belum ada prestasi" />
            @endforelse
        </div>
    </div>
</section>

<section class="bg-teal-700 text-white" data-reveal>
    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-14 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-teal-100">Program Sekolah</p>
            <h2 class="mt-2 text-3xl font-black">Ruang Bertumbuh untuk Setiap Siswa</h2>
            <p class="mt-4 text-sm leading-7 text-teal-50">Eksplorasi kegiatan, fasilitas, dan pendampingan yang mendukung perkembangan akademik maupun nonakademik peserta didik.</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('extracurriculars.index') }}" class="rounded-md bg-white px-5 py-3 text-sm font-bold text-teal-800 hover:bg-teal-50">Ekstrakurikuler</a>
                <a href="{{ route('facilities.index') }}" class="rounded-md border border-white/50 px-5 py-3 text-sm font-bold text-white hover:bg-white/10">Fasilitas</a>
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach($extracurriculars->take(2) as $item)
                <div class="card-lift rounded-lg bg-white p-5 text-slate-950 shadow-sm">
                    <h3 class="font-extrabold">{{ $item->name }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ Site::excerpt($item->description, 120) }}</p>
                </div>
            @endforeach
            @foreach($facilities->take(2) as $facility)
                <div class="card-lift rounded-lg bg-white p-5 text-slate-950 shadow-sm">
                    <h3 class="font-extrabold">{{ $facility->name }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ Site::excerpt($facility->description, 120) }}</p>
                </div>
            @endforeach
            @if($extracurriculars->isEmpty() && $facilities->isEmpty())
                <div class="rounded-lg bg-white p-5 text-slate-950 shadow-sm sm:col-span-2">
                    <x-public.empty-state title="Program sekolah belum tersedia" />
                </div>
            @endif
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-14" data-reveal>
    <div class="grid gap-8 lg:grid-cols-[1fr_0.85fr]">
        <div>
            <x-public.section-header eyebrow="Galeri" title="Dokumentasi Kegiatan" />
            <div class="grid gap-4 sm:grid-cols-2">
                @forelse($albums as $album)
                    <a href="{{ route('gallery.index') }}" class="card-lift group overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                        <x-public.image :src="$album->cover_image ?: $album->photos->first()?->image" :alt="$album->title" type="gallery" class="h-48 w-full object-cover transition group-hover:scale-105" />
                        <div class="p-4">
                            <p class="text-xs font-bold uppercase text-teal-700">{{ $album->category ?: 'Album' }}</p>
                            <h3 class="mt-1 font-extrabold text-slate-950">{{ $album->title }}</h3>
                        </div>
                    </a>
                @empty
                    <x-public.empty-state title="Belum ada galeri" />
                @endforelse
            </div>
        </div>
        <div>
            <x-public.section-header eyebrow="Layanan" title="Dokumen Publik" />
            <div class="grid gap-4">
                @forelse($downloads as $download)
                    <x-public.download-item :download="$download" />
                @empty
                    <x-public.empty-state title="Belum ada dokumen" />
                @endforelse
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50" data-reveal>
    <div class="mx-auto max-w-7xl px-4 py-14">
        <x-public.section-header eyebrow="Tenaga Pendidik" title="Guru dan Staf" />
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($teachers as $teacher)
                <x-public.person-card :teacher="$teacher" />
            @empty
                <x-public.empty-state title="Data guru dan staf belum tersedia" />
            @endforelse
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('teachers.index') }}" class="rounded-md bg-teal-700 px-6 py-3 text-sm font-bold text-white hover:bg-teal-800">Lihat Guru dan Staf</a>
        </div>
    </div>
</section>

<x-public.cta-ppdb />
@endsection
