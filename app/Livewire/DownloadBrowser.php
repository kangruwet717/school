<?php

namespace App\Livewire;

use App\Models\Download;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DownloadBrowser extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $q = '';

    #[Url(as: 'category', except: '')]
    public string $category = '';

    public function updated($property): void
    {
        if (in_array($property, ['q', 'category'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        return view('livewire.download-browser', [
            'items' => Download::published()
                ->when($this->q, fn ($query) => $query->where('title', 'like', "%{$this->q}%"))
                ->when($this->category, fn ($query) => $query->where('category', $this->category))
                ->latest()
                ->paginate(12),
            'categories' => Download::published()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
        ]);
    }
}
