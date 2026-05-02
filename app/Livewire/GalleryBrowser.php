<?php

namespace App\Livewire;

use App\Models\GalleryAlbum;
use App\Models\GalleryVideo;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class GalleryBrowser extends Component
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
        return view('livewire.gallery-browser', [
            'albums' => GalleryAlbum::published()
                ->with('photos')
                ->when($this->q, fn ($query) => $query->where('title', 'like', "%{$this->q}%"))
                ->when($this->category, fn ($query) => $query->where('category', $this->category))
                ->latest('published_at')
                ->paginate(9),
            'videos' => GalleryVideo::published()
                ->when($this->q, fn ($query) => $query->where('title', 'like', "%{$this->q}%"))
                ->when($this->category, fn ($query) => $query->where('category', $this->category))
                ->latest('published_at')
                ->take(6)
                ->get(),
            'categories' => GalleryAlbum::whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
        ]);
    }
}
