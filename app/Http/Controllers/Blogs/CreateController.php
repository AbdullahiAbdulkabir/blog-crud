<?php

namespace App\Http\Controllers\Blogs;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\CreateRequest;
use App\Services\BlogService;
use Illuminate\Http\JsonResponse;

class CreateController extends Controller
{
    public function __invoke(CreateRequest $request, BlogService $blogService): JsonResponse
    {
        $blogService->create($request->validated());

        return $this->success('Blog Created Successfully');
    }
}
