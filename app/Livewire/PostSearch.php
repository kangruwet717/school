<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Post;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class PostSearch extends Component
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
        $items = Post::published()
            ->with('category')
            ->when($this->q, fn ($query) => $query->where(fn ($query) => $query
                ->where('title', 'like', "%{$this->q}%")
                ->orWhere('excerpt', 'like', "%{$this->q}%")
                ->orWhere('content', 'like', "%{$this->q}%")))
            ->when($this->category, fn ($query) => $query->whereHas('category', fn ($query) => $query->where('slug', $this->category)))
            ->latest('published_at')
            ->paginate(9);

        return view('livewire.post-search', [
            'items' => $items,
            'categories' => Category::where('type', 'post')->orderBy('name')->get(),
        ]);
    }
}
