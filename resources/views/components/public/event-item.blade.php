@props(['event'])

<article class="card-lift flex gap-4 rounded-lg border border-slate-200 bg-white p-4 shadow-sm">
    <div class="grid h-16 w-16 shrink-0 place-items-center rounded-md bg-teal-700 text-center text-white">
        <span>
            <span class="block text-lg font-extrabold">{{ optional($event->start_date)->format('d') }}</span>
            <span class="block text-xs font-bold uppercase">{{ optional($event->start_date)->format('M') }}</span>
        </span>
    </div>
    <div>
        <h3 class="font-extrabold text-slate-950">{{ $event->title }}</h3>
        <p class="mt-1 text-sm text-slate-500">{{ $event->start_time }} @if($event->location) - {{ $event->location }} @endif</p>
        <p class="mt-2 text-sm leading-6 text-slate-600">{{ \App\Support\Site::excerpt($event->description, 110) }}</p>
    </div>
</article>
