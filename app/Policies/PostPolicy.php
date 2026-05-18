<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Post;
use App\Models\Category;

class PostPolicy
{
    public function delete(User $user, Post $post): bool
    {
       return $post->user()->is($user) ||
            $user->roles()->where('name', 'admin')->exists();
    }

    public function update(User $user, Post $post): bool
    {
        return $post->user()->is($user) ||
            $user->roles()->where('name', 'admin')->exists();
    }

    public function isAdmin(User $user): bool
    {
        return $user->roles()->where('name', 'admin')->exists() ;
    }

    public function canSeeHisOwn(): bool
    {
        return true;
    }
 }

