<?php

namespace App\Livewire;

use App\Models\Teacher;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class TeacherDirectory extends Component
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
        return view('livewire.teacher-directory', [
            'items' => Teacher::active()
                ->when($this->q, fn ($query) => $query->where('name', 'like', "%{$this->q}%"))
                ->when($this->category, fn ($query) => $query->where('category', $this->category))
                ->orderBy('sort_order')
                ->paginate(12),
        ]);
    }
}
