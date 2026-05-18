<?php

namespace App\Http\Controllers\Api\V1\Editor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Http\Requests\PostListRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * @group editor endopoints for editing posts
 */
class PostController extends Controller
{
    use AuthorizesRequests;

    /**
     * POST post
     *
     * Create a new post. Can only be one by admin and editor, the rest can not
     * create new posts. Admin can create even in inactive category
     *
     * @authenticated
     *
     * @response 403 {"message": "this category is inactive"}
     * @response 201 shows the new post
     */
    public function store(Category $category, PostRequest $request)
    {
        if (!auth()->user()->roles()->where('name', 'admin')->exists() && !$category->active) {
            return response()->json([
                'message' => 'this category is inactive',
            ], 403);
        }
        $post = $category->posts()->create($request->validated());

        return new PostResource($post);
    }

    /**
     * PUT post
     *
     * Updates already existing post. Can only be updated if it is created by
     * user of if the user is admin.
     *
     * @authenticated
     *
     * @response 403 shows error if wrong user or not admin
     * @response 201 shows the updated post
     */
    public function update(Category $category, Post $post, PostListRequest $request)
    {
        $this->authorize('update', $post);
        $post->update($request->validated());

        return new PostResource($post);
    }

    /**
     * DELETE post
     *
     * Deletes existing post. Can only be deleted if it is created by user or
     * if the user is admin.
     *
     * @authenticated
     *
     * @response 403 shows error if wrong user or not admin
     * @response 200
     */
    public function destroy(Category $category, Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();

        return response()->json([
            'message' => 'This post was successfully deleted',
        ]);
    }
}

