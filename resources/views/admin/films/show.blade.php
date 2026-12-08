@extends('layouts.admin')

@section('title', $film->name)
@section('header', $film->name)

@section('content')
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr><th style="width: 220px">ID</th><td>{{ $film->id }}</td></tr>
                <tr><th>Название</th><td>{{ $film->name }}</td></tr>
                <tr><th>Страна</th><td>{{ $film->country?->name }}</td></tr>
                <tr><th>Год выпуска</th><td>{{ $film->year_of_issue }}</td></tr>
                <tr><th>Длительность</th><td>{{ $film->duration }} мин.</td></tr>
                <tr><th>Возрастное ограничение</th><td>{{ $film->age }}+</td></tr>
                <tr>
                    <th>Жанры</th>
                    <td>{{ $film->categories->pluck('name')->implode(', ') ?: '—' }}</td>
                </tr>
                <tr>
                    <th>Постер</th>
                    <td>
                        @if ($film->link_img)
                            <a href="{{ $film->link_img }}" target="_blank" rel="noopener">{{ $film->link_img }}</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Кинопоиск</th>
                    <td>
                        @if ($film->link_kinopoisk)
                            <a href="{{ $film->link_kinopoisk }}" target="_blank" rel="noopener">{{ $film->link_kinopoisk }}</a>
                        @else
                            —
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Видео</th>
                    <td><a href="{{ $film->link_video }}" target="_blank" rel="noopener">{{ $film->link_video }}</a></td>
                </tr>
                <tr>
                    <th>Средняя оценка</th>
                    <td>{{ $average !== null ? number_format($average, 1) : 'нет оценок' }} (оценок: {{ $film->ratings_count }})</td>
                </tr>
                <tr><th>Отзывов</th><td>{{ $film->reviews_count }}</td></tr>
                <tr><th>Добавлен</th><td>{{ $film->created_at?->format('d.m.Y H:i') }}</td></tr>
            </table>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-warning">Изменить</a>
            <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-info">Жанры фильма</a>
            <a href="{{ route('admin.films.reviews.index', $film) }}" class="btn btn-secondary">Отзывы</a>
            <a href="{{ route('admin.films.ratings.index', $film) }}" class="btn btn-secondary">Оценки</a>
            <a href="{{ route('admin.films.index') }}" class="btn btn-default">К списку</a>
        </div>
    </div>
@endsection
