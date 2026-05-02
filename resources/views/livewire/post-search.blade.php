<div>
    <div class="mb-6 grid gap-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-[1fr_220px]">
        <input wire:model.live.debounce.400ms="q" type="search" placeholder="Cari berita..." class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
        <select wire:model.live="category" class="rounded-md border border-slate-300 px-4 py-3 text-sm focus:border-teal-700 focus:outline-none">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->slug }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid gap-5 md:grid-cols-3">
        @forelse($items as $post)
            <x-public.post-card :post="$post" />
        @empty
            <div class="md:col-span-3"><x-public.empty-state title="Berita tidak ditemukan" /></div>
        @endforelse
    </div>

    <div class="mt-8">{{ $items->links() }}</div>
</div>
