@props(['announcement'])

<article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-slate-500">{{ optional($announcement->published_at)->format('d M Y') }}</p>
            <h3 class="mt-2 font-extrabold text-slate-950">{{ $announcement->title }}</h3>
        </div>
        @if($announcement->is_important)
            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">Penting</span>
        @endif
    </div>
    <p class="mt-3 text-sm leading-6 text-slate-600">{{ \App\Support\Site::excerpt($announcement->content, 120) }}</p>
    <a href="{{ route('announcements.show', $announcement->slug) }}" class="mt-4 inline-flex text-sm font-bold text-teal-700">Lihat pengumuman</a>
</article>
