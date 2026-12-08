@extends('layouts.admin')

@section('title', 'Фильмы')
@section('header', 'Фильмы')

@section('content')
    <div class="card">
        <div class="card-header">
            <form method="get" action="{{ route('admin.films.index') }}" class="form-inline">
                <input type="text" name="search" class="form-control mr-2 mb-2" placeholder="Название"
                       value="{{ request('search') }}">

                <select name="country_id" class="form-control mr-2 mb-2">
                    <option value="">Все страны</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>
                            {{ $country->name }}
                        </option>
                    @endforeach
                </select>

                <select name="category_id" class="form-control mr-2 mb-2">
                    <option value="">Все жанры</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-secondary mr-2 mb-2">Фильтровать</button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-default mr-2 mb-2">Сбросить</a>
                <a href="{{ route('admin.films.create') }}" class="btn btn-primary mb-2 ml-auto">
                    <i class="fas fa-plus"></i> Добавить фильм
                </a>
            </form>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 60px">ID</th>
                        <th>Название</th>
                        <th>Страна</th>
                        <th>Жанры</th>
                        <th>Год</th>
                        <th>Возраст</th>
                        <th style="width: 260px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($films as $film)
                        <tr>
                            <td>{{ $film->id }}</td>
                            <td><a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a></td>
                            <td>{{ $film->country?->name }}</td>
                            <td>{{ $film->categories->pluck('name')->implode(', ') ?: '—' }}</td>
                            <td>{{ $film->year_of_issue }}</td>
                            <td>{{ $film->age }}+</td>
                            <td>
                                <a href="{{ route('admin.films.show', $film) }}" class="btn btn-sm btn-info">Открыть</a>
                                <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-sm btn-warning">Изменить</a>
                                <form action="{{ route('admin.films.destroy', $film) }}" method="post" class="d-inline"
                                      onsubmit="return confirm('Удалить фильм?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Фильмы не найдены</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $films->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
