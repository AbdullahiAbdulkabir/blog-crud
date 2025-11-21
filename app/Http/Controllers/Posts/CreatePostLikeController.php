<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;

class CreatePostLikeController extends Controller
{
    public function __invoke(PostService $postService, Post $post): JsonResponse
    {
        $postService->like($post->id);

        return $this->success('User liked posts');
    }
}
