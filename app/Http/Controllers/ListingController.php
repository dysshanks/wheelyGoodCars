<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Tag;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ListingController extends Controller
{
    public function index()
    {
        try {
            $query = Car::whereNull('sold_at')->with('tags', 'images');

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

        } catch (\Exception $e) {
            logger()->error('Failed to load listings', ['error' => $e->getMessage()]);
            $listings = collect();
            $tags = collect();
            return view('listings.index', compact('listings', 'tags'));
        }
    }

    public function show(Car $listing)
    {
        try {
            if ($listing->isSold()) {
                throw new ModelNotFoundException('Deze auto is niet meer beschikbaar.');
            }

            $listing->load('tags', 'images');
            $listing->increment('views');

            return view('listings.show', compact('listing'));

        } catch (ModelNotFoundException $e) {
            return redirect()->route('listings.index')
                ->with('error', 'Deze auto is niet meer beschikbaar.');
        } catch (\Exception $e) {
            logger()->error('Failed to show listing', [
                'listing_id' => $listing->id ?? 'unknown',
                'error' => $e->getMessage(),
            ]);
            return redirect()->route('listings.index')
                ->with('error', 'Kon auto niet laden.');
        }
    }
}
