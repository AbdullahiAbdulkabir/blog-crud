<?php

namespace App\Http\Controllers\Blogs;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Services\BlogService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ListController extends Controller
{
    public function __invoke(Request $request, BlogService $blogService): AnonymousResourceCollection
    {
        $perPage = $request->get('per_page');

        return BlogResource::collection($blogService->list($perPage));
    }
}
