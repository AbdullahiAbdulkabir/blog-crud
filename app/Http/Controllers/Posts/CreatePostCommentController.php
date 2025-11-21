<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\CreatePostCommentRequest;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;

class CreatePostCommentController extends Controller
{
    public function __invoke(CreatePostCommentRequest $request, PostService $postService, Post $post): JsonResponse
    {
        $postService->comment($post->id, $request->validated());

        return $this->success('User comment on post');
    }
}
