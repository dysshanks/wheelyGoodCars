<?php

namespace App\Livewire;

use App\Models\Car;
use App\Models\Tag;
use Livewire\Component;
use Livewire\WithPagination;

class ListingSearch extends Component
{
    use WithPagination;

    public string $search = '';
    public string $tagFilter = '';
    protected $queryString = ['search', 'tagFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingTagFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Car::whereNull('sold_at')->with('tags', 'images');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('make', 'like', "%{$this->search}%")
                  ->orWhere('model', 'like', "%{$this->search}%");
            });
        }

        if ($this->tagFilter) {
            $query->whereHas('tags', fn ($q) => $q->where('tags.id', $this->tagFilter));
        }

        $listings = $query->latest()->paginate(12);
        $tags = Tag::withCount('cars')->orderByDesc('cars_count')->get();

        return view('livewire.listing-search', compact('listings', 'tags'));
    }
}
