<?php

namespace App\Observers;

use App\Models\Comment;

class CommentObserver
{
    /**
     * Handle the Comment "created" event.
     */
    public function creating(Comment $comment): void
    {
        if (!$comment->created_by) {
            $comment->created_by = auth()->user()->id;
        }
    }
}
