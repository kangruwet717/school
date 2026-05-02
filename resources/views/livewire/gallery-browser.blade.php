<div x-data="{ open: false, image: '', caption: '' }">
    <div class="mb-6 grid gap-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_220px]">
        <input wire:model.live.debounce.400ms="q" type="search" placeholder="Cari album..." class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
        <select wire:model.live="category" class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category }}">{{ $category }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid gap-5 md:grid-cols-3">
        @forelse($albums as $album)
            <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <button type="button" class="block w-full text-left" x-on:click="open = true; image = '{{ \App\Support\Site::image($album->cover_image ?: $album->photos->first()?->image, 'gallery') }}'; caption = '{{ $album->title }}'">
                    <x-public.image :src="$album->cover_image ?: $album->photos->first()?->image" :alt="$album->title" type="gallery" class="h-52 w-full object-cover" />
                </button>
                <div class="p-5">
                    <p class="text-xs font-bold uppercase text-teal-700">{{ $album->category ?: 'Album' }}</p>
                    <h3 class="mt-1 font-extrabold text-slate-950">{{ $album->title }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ \App\Support\Site::excerpt($album->description, 110) }}</p>
                    <p class="mt-3 text-xs text-slate-500">{{ $album->photos->count() }} foto</p>
                </div>
            </article>
        @empty
            <div class="md:col-span-3"><x-public.empty-state title="Album galeri tidak ditemukan" /></div>
        @endforelse
    </div>

    <div class="mt-8">{{ $albums->links() }}</div>

    <div class="mt-12">
        <x-public.section-header eyebrow="Video" title="Video Kegiatan" description="Dokumentasi video kegiatan sekolah dari YouTube." />
        <div class="grid gap-5 md:grid-cols-2">
            @forelse($videos as $video)
                <article class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                    <div class="aspect-video bg-slate-950">
                        <iframe class="h-full w-full" src="{{ $video->embed_url }}" title="{{ $video->title }}" allowfullscreen loading="lazy"></iframe>
                    </div>
                    <div class="p-5">
                        <p class="text-xs font-bold uppercase text-teal-700">{{ $video->category ?: 'Video' }}</p>
                        <h3 class="mt-1 font-extrabold text-slate-950">{{ $video->title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ \App\Support\Site::excerpt($video->description, 120) }}</p>
                    </div>
                </article>
            @empty
                <div class="md:col-span-2"><x-public.empty-state title="Video belum tersedia" /></div>
            @endforelse
        </div>
    </div>

    <div x-cloak x-show="open" x-transition class="fixed inset-0 z-50 grid place-items-center bg-slate-950/85 p-4" x-on:click.self="open = false">
        <div class="w-full max-w-4xl overflow-hidden rounded-lg bg-white">
            <img x-bind:src="image" x-bind:alt="caption" class="max-h-[78vh] w-full object-contain bg-slate-900">
            <div class="flex items-center justify-between gap-4 p-4">
                <p class="font-bold text-slate-900" x-text="caption"></p>
                <button type="button" class="rounded-md border px-3 py-2 text-sm font-bold" x-on:click="open = false">Tutup</button>
            </div>
        </div>
    </div>
</div>
