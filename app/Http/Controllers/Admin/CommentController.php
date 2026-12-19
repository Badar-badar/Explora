<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CommentIndexRequest;
use App\Http\Requests\Admin\BulkCommentModerationRequest;
use App\Models\Comment;
use App\Repositories\CommentRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function __construct(private readonly CommentRepository $comments) {}
    public function index(CommentIndexRequest $request): View
    {
        $filters = $request->validated();
        $search = trim($filters['q'] ?? '');

        return view('admin.comments.index', [
            'title' => 'Manage Reviews',
            'comments' => $this->comments->paginateForAdmin($filters['status'] ?? null, $search === '' ? null : $search),
            'statusCounts' => $this->comments->statusCounts(),
            'filters' => ['status' => $filters['status'] ?? '', 'q' => $search],
        ]);
    }
    public function bulk(BulkCommentModerationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $count = $this->comments->bulkModerate($data['comment_ids'], $data['action']);
        $labels = ['approve' => 'approved', 'reject' => 'rejected', 'delete' => 'deleted'];
        $filters = array_filter(['status' => $data['status'] ?? null, 'q' => $data['q'] ?? null]);

        return to_route('admin.comments', $filters)->with('status', "{$count} reviews {$labels[$data['action']]}.");
    }
    public function approve(Comment $comment): RedirectResponse { $this->comments->setStatus($comment, 'Active'); return to_route('admin.comments')->with('status', 'Review approved.'); }
    public function reject(Comment $comment): RedirectResponse { $this->comments->setStatus($comment, 'Blocked'); return to_route('admin.comments')->with('status', 'Review rejected.'); }
    public function destroy(Comment $comment): RedirectResponse { $this->comments->delete($comment); return to_route('admin.comments')->with('status', 'Review deleted.'); }
}
