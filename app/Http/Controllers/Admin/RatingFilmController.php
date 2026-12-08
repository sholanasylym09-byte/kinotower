<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RatingFilmController extends Controller
{
    public function index(?Film $film = null): View
    {
        $ratings = Rating::with([
                'film' => fn ($q) => $q->withTrashed(),
                'user' => fn ($q) => $q->withTrashed(),
            ])
            ->when($film, fn ($q) => $q->where('film_id', $film->id))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.ratings.index', compact('ratings', 'film'));
    }

    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return back()->with('success', 'Оценка удалена');
    }
}
