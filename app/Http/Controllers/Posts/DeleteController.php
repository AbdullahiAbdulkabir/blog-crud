<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;

class DeleteController extends Controller
{
    public function __invoke(PostService $postService, Post $post): JsonResponse
    {
        $postService->delete($post->id);

        return $this->success('Post deleted Successfully');
    }
}
