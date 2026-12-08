@extends('layouts.admin')

@php($isEdit = $film->exists)

@section('title', $isEdit ? 'Изменение фильма' : 'Новый фильм')
@section('header', $isEdit ? 'Изменение фильма' : 'Новый фильм')

@section('content')
    <div class="card">
        <form action="{{ $isEdit ? route('admin.films.update', $film) : route('admin.films.store') }}" method="post">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="card-body">
                <div class="form-group">
                    <label for="name">Название</label>
                    <input type="text" name="name" id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $film->name) }}" maxlength="150" required>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="country_id">Страна</label>
                    <select name="country_id" id="country_id"
                            class="form-control @error('country_id') is-invalid @enderror" required>
                        <option value="">— выберите —</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}"
                                @selected(old('country_id', $film->country_id) == $country->id)>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('country_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="row">
                    <div class="col-md-4 form-group">
                        <label for="duration">Длительность (мин.)</label>
                        <input type="number" name="duration" id="duration" min="1" max="65535"
                               class="form-control @error('duration') is-invalid @enderror"
                               value="{{ old('duration', $film->duration) }}" required>
                        @error('duration')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="year_of_issue">Год выпуска</label>
                        <input type="number" name="year_of_issue" id="year_of_issue" min="1888"
                               class="form-control @error('year_of_issue') is-invalid @enderror"
                               value="{{ old('year_of_issue', $film->year_of_issue) }}" required>
                        @error('year_of_issue')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="col-md-4 form-group">
                        <label for="age">Возраст (0, 6, 12, 16, 18)</label>
                        <input type="number" name="age" id="age" min="0" max="21"
                               class="form-control @error('age') is-invalid @enderror"
                               value="{{ old('age', $film->age) }}" required>
                        @error('age')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="link_img">Ссылка на постер</label>
                    <input type="text" name="link_img" id="link_img" maxlength="255"
                           class="form-control @error('link_img') is-invalid @enderror"
                           value="{{ old('link_img', $film->link_img) }}">
                    @error('link_img')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="link_kinopoisk">Ссылка на Кинопоиск</label>
                    <input type="text" name="link_kinopoisk" id="link_kinopoisk" maxlength="255"
                           class="form-control @error('link_kinopoisk') is-invalid @enderror"
                           value="{{ old('link_kinopoisk', $film->link_kinopoisk) }}">
                    @error('link_kinopoisk')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="link_video">Ссылка на видео</label>
                    <input type="text" name="link_video" id="link_video" maxlength="255"
                           class="form-control @error('link_video') is-invalid @enderror"
                           value="{{ old('link_video', $film->link_video) }}" required>
                    @error('link_video')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-default">Отмена</a>
            </div>
        </form>
    </div>
@endsection
