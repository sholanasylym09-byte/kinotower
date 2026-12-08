<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('filter', 'active');

        $query = User::with('gender')->orderByDesc('id');

        if ($filter === 'deleted') {
            $query->onlyTrashed();
        } elseif ($filter === 'all') {
            $query->withTrashed();
        } else {
            $filter = 'active';
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users', 'filter'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return back()->with('success', 'Пользователь удалён');
    }

    public function restore(User $user): RedirectResponse
    {
        $user->restore();

        return back()->with('success', 'Пользователь восстановлен');
    }
}
