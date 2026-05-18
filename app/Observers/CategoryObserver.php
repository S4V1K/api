<?php

namespace App\Observers;

use App\Models\Category;

class CategoryObserver
{
    /**
     * Handle the category "created" event.
     */
    public function creating(Category $category): void
    {
        $category->slug = str($category->name)->slug();
    }

    public function deleting(Category $category): void
    {
        $category->posts()->delete();
    }
}
