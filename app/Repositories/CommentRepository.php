<?php

namespace App\Repositories;

use App\Models\Comment;
use App\Models\Mobile;

class CommentRepository
{
    public function allForAdmin()
    {
        return Comment::with(['mobile.brand', 'user'])->latest()->get();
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

    public function delete(Comment $comment): void { $comment->delete(); }
}
