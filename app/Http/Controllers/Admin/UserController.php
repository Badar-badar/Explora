<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Http\Requests\Admin\UserIndexRequest;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private readonly UserRepository $users) {}

    public function index(UserIndexRequest $request): View
    {
        $search = trim((string) $request->validated('q'));
        return view('admin.users.index', [
            'title' => 'Manage Users',
            'users' => $this->users->paginateForAdmin($search === '' ? null : $search),
            'search' => $search,
        ]);
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['title' => 'Edit ' . $user->name, 'user' => $user]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->users->updateAccess($user, $request->validated());
        return to_route('admin.users')->with('status', 'User access updated.');
    }
}
