<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Tag;

class ListingController extends Controller
{
    public function index()
    {
        $query = Car::whereNull('sold_at')->with('tags');

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('make', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($tagId = request('tag')) {
            $query->whereHas('tags', fn ($q) => $q->where('tags.id', $tagId));
        }

        $listings = $query->latest()->paginate(12);
        $tags = Tag::withCount('cars')->orderByDesc('cars_count')->get();

        return view('listings.index', compact('listings', 'tags'));
    }

    public function show(Car $listing)
    {
        abort_if($listing->isSold(), 404);

        $listing->increment('views');

        return view('listings.show', compact('listing'));
    }
}
