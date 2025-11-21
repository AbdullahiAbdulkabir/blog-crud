<?php

namespace App\Http\Controllers\Blogs;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Services\BlogService;
use Illuminate\Http\JsonResponse;

class DeleteController extends Controller
{
    public function __invoke(BlogService $blogService, Blog $blog): JsonResponse
    {
        $blogService->delete($blog->id);

        return $this->success('Blog deleted Successfully');
    }
}
