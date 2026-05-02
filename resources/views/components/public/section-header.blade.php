@props(['eyebrow' => null, 'title', 'description' => null, 'action' => null])

<div class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
    <div>
        @if($eyebrow)
            <p class="text-sm font-bold uppercase tracking-wide text-teal-700">{{ $eyebrow }}</p>
        @endif
        <h2 class="mt-1 text-2xl font-extrabold text-slate-950 md:text-3xl">{{ $title }}</h2>
        @if($description)
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">{{ $description }}</p>
        @endif
    </div>
    @if($action)
        <div>{{ $action }}</div>
    @endif
</div>
