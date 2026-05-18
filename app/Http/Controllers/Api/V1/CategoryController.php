<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
use App\Http\Requests\CategoryListRequest;

class CategoryController extends Controller
{
    /**
     * GET category
     *
     * Shows all available categories that are "active".
     *
     * @response {"data":[{"name":"Maxime minus.","description":"Vel minus sit veritatis porro. Pariatur ratione suscipit nobis et minus et accusantium.","slug":"maxime-minus"}],"links":{"first":"http:\/\/127.0.0.1:8000\/api\/v1\/category?page=1","last":"http:\/\/127.0.0.1:8000\/api\/v1\/category?page=1","prev":null,"next":null},"meta":{"current_page":1,"from":1,"last_page":1,"links":[{"url":null,"label":"&laquo; Previous","page":null,"active":false},{"url":"http:\/\/127.0.0.1:8000\/api\/v1\/category?page=1","label":"1","page":1,"active":true},{"url":null,"label":"Next &raquo;","page":null,"active":false}],"path":"http:\/\/127.0.0.1:8000\/api\/v1\/category","per_page":15,"to":1,"total":1}}
     */
    public function index(CategoryListRequest $request)
    {
        $categories = Category::where('active', true)
            ->when($request->name, function($query) use ($request) {
                $query->whereLike('name', '%'.$request->name.'%');
            })
            ->when($request->sortOrder, function($query) use ($request) {
                $query->orderBy('slug', $request->sortOrder);
            })
            ->paginate();

        return CategoryResource::collection($categories);
    }
}

