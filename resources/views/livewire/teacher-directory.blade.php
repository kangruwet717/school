<div>
    <div class="mb-6 grid gap-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_220px]">
        <input wire:model.live.debounce.400ms="q" type="search" placeholder="Cari nama guru atau staf..." class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
        <select wire:model.live="category" class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
            <option value="">Semua kategori</option>
            <option value="pimpinan">Pimpinan</option>
            <option value="guru">Guru</option>
            <option value="staf">Staf</option>
        </select>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @forelse($items as $teacher)
            <x-public.person-card :teacher="$teacher" />
        @empty
            <div class="sm:col-span-2 lg:col-span-4"><x-public.empty-state title="Data guru/staf tidak ditemukan" /></div>
        @endforelse
    </div>

    <div class="mt-8">{{ $items->links() }}</div>
</div>
