<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\Mobile;

class CommentRepository
{
    public function paginateForAdmin(?string $status = null, ?string $search = null)
    {
        return Comment::with(['mobile.brand', 'user'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($search, fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('mobile', fn ($mobileQuery) => $mobileQuery
                        ->where('model', 'like', "%{$search}%")
                        ->orWhereHas('brand', fn ($brandQuery) => $brandQuery->where('name', 'like', "%{$search}%")));
            }))
            ->latest()
            ->paginate(20)
            ->withQueryString();
    }

    public function statusCounts(): array
    {
        $counts = Comment::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return collect(['Pending', 'Active', 'Blocked'])
            ->mapWithKeys(fn ($status) => [$status => (int) ($counts[$status] ?? 0)])
            ->all();
    }

    public function createPending(Mobile $mobile, array $data): Comment
    {
        return $mobile->comments()->create($data + ['status' => 'Pending']);
    }

    public function setStatus(Comment $comment, string $status): Comment
    {
        $comment->update(['status' => $status]);
        return $comment;
    }

    public function bulkModerate(array $commentIds, string $action): int
    {
        $comments = Comment::whereKey($commentIds);

        if ($action === 'delete') return $comments->delete();

        $status = ['approve' => 'Active', 'reject' => 'Blocked'][$action];
        return $comments->update(['status' => $status, 'updated_at' => now()]);
    }

    public function delete(Comment $comment): void { $comment->delete(); }
}
