@php
    use App\Support\Site;

    $schoolName = Site::get('school_name', 'SMA Negeri Contoh');
    $logo = Site::get('logo');
    $whatsappUrl = Site::whatsappUrl();
    $pageTitle = $title ?? Site::get('default_meta_title', config('app.name'));
    $pageDescription = $description ?? Site::get('default_meta_description', 'Website resmi sekolah.');
    $canonical = $canonical ?? url()->current();
    $ogImage = $ogImage ?? Site::image(Site::get('hero_image'), 'school');
    $googleAnalyticsId = Site::get('google_analytics_id');
    $searchConsoleVerification = Site::get('google_search_console_verification');
    $metaPixelId = Site::get('meta_pixel_id');
    $isHome = request()->routeIs('home');
    $navGroups = [
        [
            'label' => 'Profil Sekolah',
            'items' => [
                ['label' => 'Profil', 'route' => 'profile'],
                ['label' => 'Sejarah', 'route' => 'profile', 'params' => ['sejarah']],
                ['label' => 'Visi dan Misi', 'route' => 'profile', 'params' => ['visi-misi']],
                ['label' => 'Guru dan Staf', 'route' => 'teachers.index'],
            ],
        ],
        [
            'label' => 'Akademik',
            'items' => [
                ['label' => 'Kurikulum', 'route' => 'academic', 'params' => ['kurikulum']],
                ['label' => 'Program Pembelajaran', 'route' => 'academic', 'params' => ['program-pembelajaran']],
                ['label' => 'Kalender Akademik', 'route' => 'academic', 'params' => ['kalender-akademik']],
                ['label' => 'Jadwal Pelajaran', 'route' => 'academic', 'params' => ['jadwal-pelajaran']],
            ],
        ],
        [
            'label' => 'Informasi',
            'items' => [
                ['label' => 'Berita', 'route' => 'posts.index'],
                ['label' => 'Pengumuman', 'route' => 'announcements.index'],
                ['label' => 'Agenda', 'route' => 'events.index'],
                ['label' => 'Download', 'route' => 'downloads.index'],
            ],
        ],
        [
            'label' => 'Layanan',
            'items' => [
                ['label' => 'PPDB', 'route' => 'ppdb'],
                ['label' => 'Galeri', 'route' => 'gallery.index'],
                ['label' => 'Fasilitas', 'route' => 'facilities.index'],
                ['label' => 'Kontak', 'route' => 'contact'],
            ],
        ],
        [
            'label' => 'Kesiswaan',
            'items' => [
                ['label' => 'Kesiswaan', 'route' => 'student-affairs'],
                ['label' => 'Prestasi', 'route' => 'achievements.index'],
                ['label' => 'Ekstrakurikuler', 'route' => 'extracurriculars.index'],
                ['label' => 'Alumni', 'route' => 'alumni'],
            ],
        ],
    ];
    $navUrl = fn (array $item) => route($item['route'], $item['params'] ?? []);
@endphp
<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $schoolName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    @if($searchConsoleVerification)
        <meta name="google-site-verification" content="{{ $searchConsoleVerification }}">
    @endif
    @if(Site::get('favicon'))
        <link rel="icon" href="{{ Site::image(Site::get('favicon')) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @if($googleAnalyticsId)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $googleAnalyticsId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $googleAnalyticsId }}');
        </script>
    @endif
    @if($metaPixelId)
        <script>
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window, document,'script',
            'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $metaPixelId }}');
            fbq('track', 'PageView');
        </script>
    @endif
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased" x-data="{ mobileOpen: false, showTop: false, scrolled: false }" x-on:scroll.window="showTop = window.scrollY > 500; scrolled = window.scrollY > 40" x-init="scrolled = window.scrollY > 40">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>
    @unless($isHome)
    <div class="border-b border-slate-200 bg-slate-950 text-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 text-xs">
            <div class="flex flex-wrap gap-4">
                <span>{{ Site::get('email', 'info@school.test') }}</span>
                <span>{{ Site::get('phone', '0274-000000') }}</span>
                <span>{{ Site::get('operational_hours', 'Senin-Jumat, 07.00-15.00') }}</span>
            </div>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="window.gtag && gtag('event', 'click_whatsapp', { event_category: 'engagement' })" class="font-semibold text-amber-300">WhatsApp Sekolah</a>
        </div>
    </div>
    @endunless

    <header class="{{ $isHome ? 'fixed inset-x-0 top-0 z-40 border-b border-white/10 bg-slate-950/25 text-white backdrop-blur-sm transition-all duration-300' : 'sticky top-0 z-40 border-b border-slate-200 bg-white/95 backdrop-blur transition-shadow duration-300' }}" x-bind:class="scrolled ? '{{ $isHome ? 'bg-slate-950/85 shadow-xl shadow-slate-950/20' : 'shadow-md shadow-slate-900/5' }}' : ''" role="banner">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                <img src="{{ Site::image($logo, 'school') }}" alt="Logo {{ $schoolName }}" class="h-11 w-11 rounded-md object-cover">
                <span class="min-w-0">
                    <span class="block truncate text-base font-extrabold {{ $isHome ? 'text-white' : 'text-slate-950' }}">{{ $schoolName }}</span>
                    <span class="block text-xs font-medium {{ $isHome ? 'text-white/80' : 'text-slate-500' }}">Website resmi sekolah</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="rounded-md px-3 py-2 text-sm font-semibold {{ $isHome ? 'text-white hover:bg-white/10' : 'text-slate-700 hover:bg-slate-100 hover:text-teal-700' }}">Beranda</a>
                @foreach($navGroups as $group)
                    <div class="relative" x-data="{ open: false }" x-on:mouseenter="open = true" x-on:mouseleave="open = false">
                        <button type="button" class="rounded-md px-3 py-2 text-sm font-semibold {{ $isHome ? 'text-white hover:bg-white/10' : 'text-slate-700 hover:bg-slate-100 hover:text-teal-700' }}" x-on:click="open = ! open" x-bind:aria-expanded="open">
                            {{ $group['label'] }}
                            <span class="ml-1">v</span>
                        </button>
                        <div x-cloak x-show="open" x-transition class="absolute left-0 top-full z-50 w-56 rounded-lg border border-slate-200 bg-white p-2 text-slate-800 shadow-xl">
                            @foreach($group['items'] as $item)
                                <a href="{{ $navUrl($item) }}" class="block rounded-md px-3 py-2 text-sm font-semibold hover:bg-slate-100 hover:text-teal-700">{{ $item['label'] }}</a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
                <a href="{{ route('ppdb') }}" class="rounded-md bg-teal-700 px-4 py-2 text-sm font-bold text-white hover:bg-teal-800">PPDB</a>
                <a href="{{ route('contact') }}" class="rounded-md border px-4 py-2 text-sm font-bold {{ $isHome ? 'border-white/60 text-white hover:bg-white/10' : 'border-slate-300 text-slate-800 hover:border-teal-700 hover:text-teal-700' }}">Kontak</a>
            </nav>

            <button type="button" class="rounded-md border px-3 py-2 text-sm font-semibold lg:hidden {{ $isHome ? 'border-white/60 text-white' : 'border-slate-300 text-slate-900' }}" x-on:click="mobileOpen = ! mobileOpen" x-bind:aria-expanded="mobileOpen" aria-controls="mobile-navigation">
                Menu
            </button>
        </div>
        <div id="mobile-navigation" class="border-t border-slate-200 bg-white lg:hidden" x-cloak x-show="mobileOpen" x-transition>
            <nav class="mx-auto grid max-w-7xl gap-1 px-4 py-3" aria-label="Navigasi mobile">
                <a href="{{ route('home') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Beranda</a>
                @foreach($navGroups as $group)
                    <details class="rounded-md border border-slate-200 bg-white">
                        <summary class="cursor-pointer px-3 py-2 text-sm font-extrabold text-slate-800">{{ $group['label'] }}</summary>
                        <div class="grid gap-1 px-3 pb-3">
                            @foreach($group['items'] as $item)
                                <a href="{{ $navUrl($item) }}" class="rounded-md px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">{{ $item['label'] }}</a>
                            @endforeach
                        </div>
                    </details>
                @endforeach
                <a href="{{ route('ppdb') }}" class="rounded-md bg-teal-700 px-3 py-2 text-sm font-bold text-white">PPDB</a>
                <a href="{{ route('contact') }}" class="rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Kontak</a>
            </nav>
        </div>
    </header>

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-slate-950 text-slate-200">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 md:grid-cols-[1.4fr_1fr_1fr]">
            <div>
                <div class="flex items-center gap-3">
                    <img src="{{ Site::image($logo, 'school') }}" alt="Logo {{ $schoolName }}" class="h-12 w-12 rounded-md object-cover">
                    <div>
                        <p class="font-extrabold text-white">{{ $schoolName }}</p>
                        <p class="text-sm text-slate-400">Profesional, informatif, dan mudah diakses.</p>
                    </div>
                </div>
                <p class="mt-4 max-w-xl text-sm leading-6 text-slate-400">{{ Site::get('address', 'Alamat sekolah belum diatur') }}</p>
            </div>
            <div>
                <h2 class="font-bold text-white">Link Cepat</h2>
                <div class="mt-3 grid gap-2 text-sm">
                    <a href="{{ route('posts.index') }}">Berita</a>
                    <a href="{{ route('announcements.index') }}">Pengumuman</a>
                    <a href="{{ route('ppdb') }}">PPDB</a>
                    <a href="{{ route('downloads.index') }}">Download</a>
                </div>
            </div>
            <div>
                <h2 class="font-bold text-white">Kontak</h2>
                <div class="mt-3 grid gap-2 text-sm text-slate-400">
                    <span>{{ Site::get('email', 'info@school.test') }}</span>
                    <span>{{ Site::get('phone', '0274-000000') }}</span>
                    <a class="font-semibold text-amber-300" href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="window.gtag && gtag('event', 'click_whatsapp', { event_category: 'engagement' })">Chat WhatsApp</a>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10 px-4 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} {{ $schoolName }}. Semua hak cipta dilindungi.
        </div>
    </footer>

    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" onclick="window.gtag && gtag('event', 'click_whatsapp', { event_category: 'engagement' })" class="fixed bottom-5 right-5 z-40 rounded-full bg-teal-700 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-teal-900/20 hover:bg-teal-800">
        WhatsApp
    </a>
    <button type="button" aria-label="Kembali ke atas" x-cloak x-show="showTop" x-transition x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })" class="fixed bottom-20 right-5 z-40 rounded-full border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 shadow-lg">
        Atas
    </button>

    @livewireScripts
</body>
</html>
