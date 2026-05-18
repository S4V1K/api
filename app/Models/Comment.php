<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Console\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\CommentObserver;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['text'])]
#[ObservedBy([CommentObserver::class])]
#[Hidden(['id'])]
class Comment extends Model
{
    use HasFactory;

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

}
