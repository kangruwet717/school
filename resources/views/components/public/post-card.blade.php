@props(['post'])

<article class="card-lift overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <x-public.image :src="$post->featured_image" :alt="$post->title" type="post" class="h-48 w-full object-cover" />
    <div class="p-5">
        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold text-slate-500">
            <span>{{ optional($post->published_at)->format('d M Y') }}</span>
            @if($post->category)
                <span class="rounded-full bg-teal-50 px-2 py-1 text-teal-700">{{ $post->category->name }}</span>
            @endif
        </div>
        <h3 class="mt-3 line-clamp-2 text-lg font-extrabold text-slate-950">{{ $post->title }}</h3>
        <p class="mt-2 line-clamp-3 text-sm leading-6 text-slate-600">{{ $post->excerpt ?: \App\Support\Site::excerpt($post->content) }}</p>
        <a href="{{ route('posts.show', $post->slug) }}" class="mt-4 inline-flex text-sm font-bold text-teal-700">Baca selengkapnya</a>
    </div>
</article>
