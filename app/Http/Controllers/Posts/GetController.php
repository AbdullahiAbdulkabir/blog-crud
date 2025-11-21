<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;

class GetController extends Controller
{
    public function __invoke(PostService $postService, Post $post): PostResource
    {
        return PostResource::make($postService->get($post->id));
    }
}
