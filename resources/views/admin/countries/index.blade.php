@extends('layouts.admin')

@section('title', 'Страны')
@section('header', 'Страны')

@section('content')
    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.countries.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Добавить страну
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 60px">ID</th>
                        <th>Название</th>
                        <th>Фильмов</th>
                        <th style="width: 200px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($countries as $country)
                        <tr>
                            <td>{{ $country->id }}</td>
                            <td>{{ $country->name }}</td>
                            <td>{{ $country->films_count }}</td>
                            <td>
                                <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-sm btn-warning">Изменить</a>
                                <form action="{{ route('admin.countries.destroy', $country) }}" method="post" class="d-inline"
                                      onsubmit="return confirm('Удалить страну?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">Стран пока нет</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $countries->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
