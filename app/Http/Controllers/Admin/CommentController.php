<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Repositories\CommentRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function __construct(private readonly CommentRepository $comments) {}
    public function index(): View { return view('admin.comments.index', ['title' => 'Manage Reviews', 'comments' => $this->comments->allForAdmin()]); }
    public function approve(Comment $comment): RedirectResponse { $this->comments->setStatus($comment, 'Active'); return to_route('admin.comments')->with('status', 'Review approved.'); }
    public function reject(Comment $comment): RedirectResponse { $this->comments->setStatus($comment, 'Blocked'); return to_route('admin.comments')->with('status', 'Review rejected.'); }
    public function destroy(Comment $comment): RedirectResponse { $this->comments->delete($comment); return to_route('admin.comments')->with('status', 'Review deleted.'); }
}
