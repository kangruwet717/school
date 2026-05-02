<div>
    <div class="mb-6 grid gap-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_220px]">
        <input wire:model.live.debounce.400ms="q" type="search" placeholder="Cari dokumen..." class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
        <select wire:model.live="category" class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category }}">{{ $category }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid gap-4">
        @forelse($items as $download)
            <x-public.download-item :download="$download" />
        @empty
            <x-public.empty-state title="Dokumen tidak ditemukan" />
        @endforelse
    </div>

    <div class="mt-8">{{ $items->links() }}</div>
</div>
