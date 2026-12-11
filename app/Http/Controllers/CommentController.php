<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Models\Comment;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    /** Display the paginated comment feed, latest first, eager-loaded with author. */
    public function index()
    {
        $comments = Comment::with('user')
            ->latest()
            ->paginate(15);

        return inertia('Comments/Index', [
            'comments' => $comments,
        ]);
    }

    /** Store a new comment for the authenticated user. */
    public function store(StoreCommentRequest $request)
    {
        $request->user()->comments()->create([
            'body' => $request->validated()['body'],
        ]);

        return redirect()
            ->route('comments.index')
            ->with('success', 'Komentar berhasil dikirim.');
    }

    /** Update an existing comment, only by its author. */
    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $comment->update(['body' => $request->validated()['body']]);

        return redirect()
            ->route('comments.index')
            ->with('success', 'Komentar berhasil diperbarui.');
    }

    /** Delete a comment, only by its author. */
    public function destroy(Comment $comment)
    {
        $this->authorize('destroy', $comment);

        DB::transaction(function () use ($comment) {
            $comment->delete();
        });

        return redirect()
            ->route('comments.index')
            ->with('success', 'Komentar berhasil dihapus.');
    }
}
