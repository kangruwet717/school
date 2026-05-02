@props(['achievement'])

<article class="card-lift overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
    <x-public.image :src="$achievement->photo" :alt="$achievement->title" type="achievement" class="h-44 w-full object-cover" />
    <div class="p-5">
        <div class="flex flex-wrap gap-2 text-xs font-bold">
            @if($achievement->level)<span class="rounded-full bg-blue-50 px-2 py-1 text-blue-700">{{ ucfirst($achievement->level) }}</span>@endif
            @if($achievement->is_featured)<span class="rounded-full bg-amber-100 px-2 py-1 text-amber-800">Unggulan</span>@endif
        </div>
        <h3 class="mt-3 font-extrabold text-slate-950">{{ $achievement->title }}</h3>
        <p class="mt-1 text-sm text-slate-500">{{ $achievement->recipient_name }}</p>
        <p class="mt-3 text-sm leading-6 text-slate-600">{{ \App\Support\Site::excerpt($achievement->description, 120) }}</p>
        <a href="{{ route('achievements.show', $achievement->slug) }}" class="mt-4 inline-flex text-sm font-bold text-teal-700">Lihat detail</a>
    </div>
</article>
