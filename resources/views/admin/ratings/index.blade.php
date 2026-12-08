@extends('layouts.admin')

@section('title', 'Оценки')
@section('header', $film ? 'Оценки фильма «' . $film->name . '»' : 'Все оценки')

@section('content')
    <div class="card">
        @if ($film)
            <div class="card-header">
                <a href="{{ route('admin.ratings.index') }}" class="btn btn-default">Все оценки</a>
                <a href="{{ route('admin.films.show', $film) }}" class="btn btn-default">К фильму</a>
            </div>
        @endif
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 60px">ID</th>
                        <th>Фильм</th>
                        <th>Пользователь</th>
                        <th>Оценка</th>
                        <th>Дата</th>
                        <th style="width: 120px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ratings as $rating)
                        <tr>
                            <td>{{ $rating->id }}</td>
                            <td>
                                @if ($rating->film)
                                    <a href="{{ route('admin.films.ratings.index', $rating->film_id) }}">{{ $rating->film->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $rating->user?->fio ?? '—' }}</td>
                            <td>{{ $rating->ball }}</td>
                            <td>{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.ratings.destroy', $rating) }}" method="post" class="d-inline"
                                      onsubmit="return confirm('Удалить оценку?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">Оценок нет</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $ratings->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
