<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FilmController extends Controller
{
    public function index(Request $request): View
    {
        $films = Film::with(['country', 'categories'])
            ->when($request->filled('country_id'), fn ($q) => $q->where('country_id', $request->integer('country_id')))
            ->when($request->filled('category_id'), fn ($q) => $q->whereHas(
                'categories',
                fn ($c) => $c->where('categories.id', $request->integer('category_id'))
            ))
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%' . $request->string('search') . '%'))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.films.index', [
            'films' => $films,
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.films.form', [
            'film' => new Film(),
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $film = Film::create($this->validated($request));

        return redirect()
            ->route('admin.films.show', $film)
            ->with('success', 'Фильм добавлен. Теперь можно назначить ему жанры.');
    }

    public function show(Film $film): View
    {
        $film->load(['country', 'categories'])->loadCount(['reviews', 'ratings']);
        $average = $film->ratings()->avg('ball');

        return view('admin.films.show', compact('film', 'average'));
    }

    public function edit(Film $film): View
    {
        return view('admin.films.form', [
            'film' => $film,
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Film $film): RedirectResponse
    {
        $film->update($this->validated($request));

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм изменён');
    }

    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Фильм удалён');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'year_of_issue' => ['required', 'integer', 'min:1888', 'max:' . (date('Y') + 5)],
            'age' => ['required', 'integer', 'min:0', 'max:21'],
            'link_img' => ['nullable', 'string', 'max:255'],
            'link_kinopoisk' => ['nullable', 'string', 'max:255'],
            'link_video' => ['required', 'string', 'max:255'],
        ]);
    }
}
