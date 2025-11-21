<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\UpdateRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;

class EditController extends Controller
{
    public function __invoke(UpdateRequest $request, PostService $postService, Post $post): JsonResponse
    {
        $postService->update(
            postId: $post->id,
            data: $request->validated()
        );
        return $this->success('Post edited successfully', PostResource::make($post->refresh()));
    }
}
