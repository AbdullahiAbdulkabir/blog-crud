<?php

namespace App\Http\Controllers\Blogs;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Models\Blog;
use App\Services\BlogService;

class GetController extends Controller
{
    public function __invoke(BlogService $blogService, Blog $blog): BlogResource
    {
        return BlogResource::make($blogService->get($blog->id));
    }
}
