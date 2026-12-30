<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::query()->orderBy('name')->paginate(15)]);
    }

    public function create(): View
    {
        return view('users.create', ['user' => new User]);
    }

    public function store(SaveUserRequest $request): RedirectResponse
    {
        $request->fillUser(new User)->save();

        return to_route('users.index')->with('success', __('User created.'));
    }

    public function edit(User $user): View
    {
        return view('users.edit', ['user' => $user]);
    }

    public function update(SaveUserRequest $request, User $user): RedirectResponse
    {
        $request->fillUser($user)->save();

        return to_route('users.index')->with('success', __('User updated.'));
    }
}
