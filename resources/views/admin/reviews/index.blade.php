@extends('layouts.admin')

@section('title', 'Отзывы')
@section('header', $film ? 'Отзывы к фильму «' . $film->name . '»' : 'Все отзывы')

@section('content')
    <div class="card">
        @if ($film)
            <div class="card-header">
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-default">Все отзывы</a>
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
                        <th>Отзыв</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th style="width: 230px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td>{{ $review->id }}</td>
                            <td>
                                @if ($review->film)
                                    <a href="{{ route('admin.films.reviews.index', $review->film_id) }}">{{ $review->film->name }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $review->user?->fio ?? '—' }}</td>
                            <td>{{ $review->message }}</td>
                            <td>{{ $review->created_at?->format('d.m.Y H:i') }}</td>
                            <td>
                                @if ($review->is_approved)
                                    <span class="badge badge-success">Одобрен</span>
                                @else
                                    <span class="badge badge-warning">На проверке</span>
                                @endif
                            </td>
                            <td>
                                @unless ($review->is_approved)
                                    <form action="{{ route('admin.reviews.approved', $review) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">Одобрить</button>
                                    </form>
                                @endunless
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="post" class="d-inline"
                                      onsubmit="return confirm('Удалить отзыв?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Отзывов нет</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $reviews->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
