<div>
    <div class="mb-6 grid gap-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_180px_160px]">
        <input wire:model.live.debounce.400ms="q" type="search" placeholder="Cari prestasi atau penerima..." class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
        <select wire:model.live="level" class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
            <option value="">Semua tingkat</option>
            <option value="sekolah">Sekolah</option>
            <option value="kota">Kota</option>
            <option value="provinsi">Provinsi</option>
            <option value="nasional">Nasional</option>
            <option value="internasional">Internasional</option>
        </select>
        <select wire:model.live="year" class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
            <option value="">Semua tahun</option>
            @foreach($years as $year)
                <option value="{{ $year }}">{{ $year }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid gap-5 md:grid-cols-3">
        @forelse($items as $achievement)
            <x-public.achievement-card :achievement="$achievement" />
        @empty
            <div class="md:col-span-3"><x-public.empty-state title="Prestasi tidak ditemukan" /></div>
        @endforelse
    </div>

    <div class="mt-8">{{ $items->links() }}</div>
</div>
