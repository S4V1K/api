<?php

namespace App\Observers;

use App\Models\Post;

class PostObserver
{
    /**
     * Handle the Post "created" event.
     */
    public function creating(Post $post): void
    {
        if (!$post->created_by) {
            $post->created_by = auth()->user()->id;
        }
        $post->slug = str($post->title)->slug();
    }

    public function deleting(Post $post): void
    {
        $post->comments()->delete();
    }
}
