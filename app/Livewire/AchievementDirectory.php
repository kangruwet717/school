<?php

namespace App\Livewire;

use App\Models\Achievement;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class AchievementDirectory extends Component
{
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $q = '';

    #[Url(as: 'level', except: '')]
    public string $level = '';

    #[Url(as: 'year', except: '')]
    public string $year = '';

    public function updated($property): void
    {
        if (in_array($property, ['q', 'level', 'year'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        return view('livewire.achievement-directory', [
            'items' => Achievement::query()
                ->when($this->q, fn ($query) => $query->where(fn ($query) => $query
                    ->where('title', 'like', "%{$this->q}%")
                    ->orWhere('recipient_name', 'like', "%{$this->q}%")))
                ->when($this->level, fn ($query) => $query->where('level', $this->level))
                ->when($this->year, fn ($query) => $query->whereYear('achievement_date', $this->year))
                ->latest('achievement_date')
                ->paginate(12),
            'years' => Achievement::whereNotNull('achievement_date')
                ->get('achievement_date')
                ->map(fn (Achievement $achievement) => $achievement->achievement_date?->format('Y'))
                ->filter()
                ->unique()
                ->sortDesc()
                ->values(),
        ]);
    }
}
