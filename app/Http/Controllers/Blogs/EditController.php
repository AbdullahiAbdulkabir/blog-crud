<?php

namespace App\Http\Controllers\Blogs;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\UpdateRequest;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use App\Services\BlogService;
use Illuminate\Http\JsonResponse;

class EditController extends Controller
{
    public function __invoke(UpdateRequest $request, BlogService $blogService, Blog $blog): JsonResponse
    {
         $blogService->update(
            blogId: $blog->id,
            data: $request->validated()
        );
        return $this->success('Blog edited successfully', BlogResource::make($blog->refresh()));
    }
}
