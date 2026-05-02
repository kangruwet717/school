@props(['download'])

<article class="card-lift flex flex-col gap-4 rounded-lg border border-slate-200 bg-white p-5 shadow-sm md:flex-row md:items-center md:justify-between">
    <div>
        <p class="text-xs font-bold uppercase text-teal-700">{{ $download->category ?: 'Dokumen' }}</p>
        <h3 class="mt-1 font-extrabold text-slate-950">{{ $download->title }}</h3>
        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $download->description }}</p>
        <p class="mt-2 text-xs text-slate-500">{{ $download->download_count }} kali diunduh</p>
    </div>
    <a href="{{ route('downloads.show', $download) }}" class="inline-flex shrink-0 justify-center rounded-md bg-teal-700 px-4 py-2 text-sm font-bold text-white hover:bg-teal-800">Download</a>
</article>
