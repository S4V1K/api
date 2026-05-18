<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Http\Resources\CommentResource;
use App\Http\Requests\CommentRequest;

class CommentController extends Controller
{
    /**
     * GET comments
     *
     * returns all comments for a certain post. If category is inactive and
     * use doesn't have admin or editor rights then it shows error 403
     *
     * @response 403 {"message": "this category is inactive"}
     * @response {"data":{"text": "text", "created_by": "Maxine1423"}}
     */
    public function index(Category $category, Post $post)
    {
        if (
            !$category->active &&
            !auth()->user()->roles()->where('name', ['admin', 'editor'])->exists()
        ) {
            return response()->json([
                'message' => 'This category is inactive',
            ], 403);
        }

        $comments = $post->comments()->paginate();
        return CommentResource::collection($comments);
    }

    /**
     * POST comments
     *
     * creates a new comment for a certain post. If the category is inactive
     * returns 403
     *
     * @authenticated
     *
     * @response 403 {"message": "This category is inactive"}
     * @response 422
     * @response 200
     */
    public function store(Category $category, Post $post, CommentRequest $request)
    {
        if (!$category->active) {
            return response()->json([
                'message' => 'This category is inactive',
            ], 403);
        }

        $comment = $post->comments()->create($request->validated());

        return new CommentResource($comment);
    }
}
