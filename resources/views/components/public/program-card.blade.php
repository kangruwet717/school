@props(['item', 'type' => 'activity'])

<article class="card-lift overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
    <x-public.image :src="$item->photo" :alt="$item->name" :type="$type" class="h-44 w-full object-cover" />
    <div class="p-5">
        <h3 class="font-extrabold text-slate-950">{{ $item->name }}</h3>
        @if(isset($item->coach_name) && $item->coach_name)
            <p class="mt-1 text-sm font-semibold text-teal-700">Pembina: {{ $item->coach_name }}</p>
        @elseif(isset($item->category) && $item->category)
            <p class="mt-1 text-sm font-semibold text-teal-700">{{ $item->category }}</p>
        @endif
        <p class="mt-3 text-sm leading-6 text-slate-600">{{ \App\Support\Site::excerpt($item->description, 130) }}</p>
        @if($type === 'facility')
            <a href="{{ route('facilities.show', $item->slug) }}" class="mt-4 inline-flex text-sm font-bold text-teal-700">Lihat detail</a>
        @else
            <a href="{{ route('extracurriculars.show', $item->slug) }}" class="mt-4 inline-flex text-sm font-bold text-teal-700">Lihat detail</a>
        @endif
    </div>
</article>
