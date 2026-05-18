<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\CategoryObserver;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Post;

#[ObservedBy([CategoryObserver::class])]
class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description'
    ];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function changeVisibility(bool $active): void
    {
        $this->active = $active;
    }
}
