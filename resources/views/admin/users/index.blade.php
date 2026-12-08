@extends('layouts.admin')

@section('title', 'Пользователи')
@section('header', 'Пользователи')

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="btn-group">
                <a href="{{ route('admin.users.index') }}"
                   class="btn btn-outline-primary {{ $filter === 'active' ? 'active' : '' }}">Активные</a>
                <a href="{{ route('admin.users.index', ['filter' => 'deleted']) }}"
                   class="btn btn-outline-primary {{ $filter === 'deleted' ? 'active' : '' }}">Удалённые</a>
                <a href="{{ route('admin.users.index', ['filter' => 'all']) }}"
                   class="btn btn-outline-primary {{ $filter === 'all' ? 'active' : '' }}">Все</a>
            </div>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 60px">ID</th>
                        <th>ФИО</th>
                        <th>Email</th>
                        <th>Пол</th>
                        <th>Дата рождения</th>
                        <th>Статус</th>
                        <th style="width: 160px">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->fio }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->gender?->name }}</td>
                            <td>{{ $user->birthday?->format('d.m.Y') ?? '—' }}</td>
                            <td>
                                @if ($user->trashed())
                                    <span class="badge badge-danger">Удалён</span>
                                @else
                                    <span class="badge badge-success">Активен</span>
                                @endif
                            </td>
                            <td>
                                @if ($user->trashed())
                                    <form action="{{ route('admin.users.restore', $user) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">Восстановить</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="post" class="d-inline"
                                          onsubmit="return confirm('Удалить пользователя?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Удалить</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center">Пользователей нет</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
