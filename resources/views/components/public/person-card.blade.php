@props(['teacher'])

<article class="card-lift rounded-lg border border-slate-200 bg-white p-5 text-center shadow-sm">
    <x-public.image :src="$teacher->photo" :alt="$teacher->name" type="teacher" class="mx-auto h-28 w-28 rounded-full object-cover" />
    <h3 class="mt-4 font-extrabold text-slate-950">{{ $teacher->name }}</h3>
    <p class="mt-1 text-sm font-semibold text-teal-700">{{ $teacher->position ?: ucfirst($teacher->category) }}</p>
    <p class="mt-2 text-sm text-slate-500">{{ $teacher->subject ?: $teacher->education }}</p>
</article>
