<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostListRequest;
use App\Models\Category;
use App\Http\Resources\PostResource;

class PostController extends Controller
{
    /**
     * GET post
     *
     * Shows posts in categories. If the category is inactive and not admin or
     * editor then shows 403 error. Can filter by username, post title,
     * post text and sort by them
     *
     * @response 403 {"message": "This category is inactive"}
     * @response {"data":[{"slug":"fugiat-vitae-error","title":"Fugiat vitae error.","text":"Fuga temporibus veniam est voluptate beatae fugit adipisci. Repellendus ut at perferendis facere.","created_by":"user","created_at":"2026-05-18T07:45:56.000000Z"},{"slug":"eos-vero-rem","title":"Eos vero rem.","text":"Et repellendus aut maiores dolores. Velit ut quidem ducimus ipsum.","created_by":"user","created_at":"2026-05-18T07:45:56.000000Z"},{"slug":"placeat-dolor-quae","title":"Placeat dolor quae.","text":"Aut fuga illum est iusto rerum neque. Est est at qui ullam dolor ut fugiat.","created_by":"user","created_at":"2026-05-18T07:45:56.000000Z"},{"slug":"adipisci-voluptatem","title":"Adipisci voluptatem.","text":"Aut ea vel molestias blanditiis enim sint. Temporibus ad et repellendus necessitatibus aut.","created_by":"user","created_at":"2026-05-18T07:45:56.000000Z"},{"slug":"error-nemo-nemo","title":"Error nemo nemo.","text":"Laboriosam voluptas magnam sunt occaecati. Est voluptatem cum id incidunt quo rerum animi.","created_by":"user","created_at":"2026-05-18T07:45:56.000000Z"},{"slug":"ipsam-perspiciatis","title":"Ipsam perspiciatis.","text":"Suscipit hic ducimus at fugit omnis commodi animi quia. Quis aperiam facilis culpa perferendis.","created_by":"user","created_at":"2026-05-18T07:45:56.000000Z"},{"slug":"nulla-aut-totam","title":"Nulla aut totam.","text":"Velit officia aut commodi vitae natus maxime. Eos ut a neque et.","created_by":"user","created_at":"2026-05-18T07:45:56.000000Z"},{"slug":"repellendus","title":"Repellendus.","text":"Dicta veritatis earum id a nulla quod. Exercitationem sed autem quibusdam sint earum.","created_by":"user","created_at":"2026-05-18T07:45:56.000000Z"},{"slug":"dolor-commodi-et-ad","title":"Dolor commodi et ad.","text":"Doloremque rerum ut officiis eaque alias quia. Nostrum nihil provident tempora veritatis et ea aut.","created_by":"user","created_at":"2026-05-18T07:45:56.000000Z"},{"slug":"voluptatem","title":"Voluptatem.","text":"Est qui ut sunt atque. Fugiat quam similique consequatur similique.","created_by":"user","created_at":"2026-05-18T07:45:56.000000Z"}],"links":{"first":"http:\/\/127.0.0.1:8000\/api\/v1\/category\/maxime-minus\/posts?page=1","last":"http:\/\/127.0.0.1:8000\/api\/v1\/category\/maxime-minus\/posts?page=1","prev":null,"next":null},"meta":{"current_page":1,"from":1,"last_page":1,"links":[{"url":null,"label":"&laquo; Previous","page":null,"active":false},{"url":"http:\/\/127.0.0.1:8000\/api\/v1\/category\/maxime-minus\/posts?page=1","label":"1","page":1,"active":true},{"url":null,"label":"Next &raquo;","page":null,"active":false}],"path":"http:\/\/127.0.0.1:8000\/api\/v1\/category\/maxime-minus\/posts","per_page":15,"to":10,"total":10}}
     */
    public function index(Category $category, PostListRequest $request)
    {
        if (
            !$category->active &&
            !auth()?->user()?->roles()->where('name', ['admin', 'editor'])->exists()
        ) {
            return response()->json([
                'message' => 'This category is inactive',
            ], 403);
        }

        $posts = $category->posts()
            ->when($request->username, function($query) use ($request) {
                $query->leftJoin('users', 'users.id', '=', 'posts.created_by');
                $query->whereLike('users.nickname', $request->username);
            })
            ->when($request->title, function($query) use ($request) {
                $query->whereLike('posts.title', '%'.$request->title.'%');
            })
            ->when($request->text, function($query) use ($request) {
                $query->whereLike('posts.text', '%'.$request->text.'%');
            })
            ->when($request->sortBy, function($query) use ($request) {
                $query->orderBy('posts.'.$request->sortBy, $request->sortOrder);
            })
            ->paginate();

        return PostResource::collection($posts);
    }
}

