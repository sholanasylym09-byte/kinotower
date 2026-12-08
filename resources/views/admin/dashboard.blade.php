@extends('layouts.admin')

@section('title', 'Главная')
@section('header', 'Главная')

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner"><h3>{{ $filmsCount }}</h3><p>Фильмы</p></div>
                <div class="icon"><i class="fas fa-video"></i></div>
                <a href="{{ route('admin.films.index') }}" class="small-box-footer">Подробнее</a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner"><h3>{{ $usersCount }}</h3><p>Пользователи</p></div>
                <div class="icon"><i class="fas fa-users"></i></div>
                <a href="{{ route('admin.users.index') }}" class="small-box-footer">Подробнее</a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner"><h3>{{ $reviewsCount }}</h3><p>Отзывы</p></div>
                <div class="icon"><i class="fas fa-comments"></i></div>
                <a href="{{ route('admin.reviews.index') }}" class="small-box-footer">Подробнее</a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner"><h3>{{ $categoriesCount }}</h3><p>Жанры</p></div>
                <div class="icon"><i class="fas fa-list"></i></div>
                <a href="{{ route('admin.categories.index') }}" class="small-box-footer">Подробнее</a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner"><h3>{{ $countriesCount }}</h3><p>Страны</p></div>
                <div class="icon"><i class="fas fa-globe"></i></div>
                <a href="{{ route('admin.countries.index') }}" class="small-box-footer">Подробнее</a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner"><h3>{{ $ratingsCount }}</h3><p>Оценки</p></div>
                <div class="icon"><i class="fas fa-star"></i></div>
                <a href="{{ route('admin.ratings.index') }}" class="small-box-footer">Подробнее</a>
            </div>
        </div>
    </div>
@endsection
