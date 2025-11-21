<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ListPostLikesController extends Controller
{
    public function __invoke(Request $request, PostService $postService): AnonymousResourceCollection
    {
        $blogId = $request->get('blog_id');
        $posts = $postService->list($blogId);

        return PostResource::collection($posts);
    }
}
