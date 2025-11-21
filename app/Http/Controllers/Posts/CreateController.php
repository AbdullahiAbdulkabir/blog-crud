<?php

namespace App\Http\Controllers\Posts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\CreateRequest;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;

class CreateController extends Controller
{
    public function __invoke(CreateRequest $request, PostService $postService): JsonResponse
    {
        $postService->create($request->validated());

        return $this->success('Post Created Successfully');
    }
}
