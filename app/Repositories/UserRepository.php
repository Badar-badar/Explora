<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function paginateForAdmin(?string $search = null)
    {
        return User::query()
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('role', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();
    }

    public function updateAccess(User $user, array $data): User
    {
        $user->update($data);
        return $user->refresh();
    }
}
