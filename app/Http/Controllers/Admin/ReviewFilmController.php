<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewFilmController extends Controller
{
    public function index(?Film $film = null): View
    {
        $reviews = Review::with([
                'film' => fn ($q) => $q->withTrashed(),
                'user' => fn ($q) => $q->withTrashed(),
            ])
            ->when($film, fn ($q) => $q->where('film_id', $film->id))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'film'));
    }

    public function approved(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => 1]);

        return back()->with('success', 'Отзыв одобрен');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён');
    }
}
