<?php
declare(strict_types=1);

namespace App\Repositories;


use App\Models\Blog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class BlogRepository
 * @package App\Repositories
 * @author Abdullahi Abdulkabir <abdullahiabdulkabir1@gmail.com>
 */
class BlogRepository
{
    public function getAllBlogs(int|null $perPage): LengthAwarePaginator
    {
        return Blog::query()->latest()->paginate($perPage);
    }

    public function createBlog(array $data): Blog
    {
        return Blog::query()->create($data);
    }

    public function updateBlog(int $blogId, array $data): int|bool
    {
        return Blog::query()->where('id', $blogId)
            ->update($data);
    }

    public function getBlog(int $blogId): Builder|Model
    {
        return Blog::query()->with(['posts', 'owner'])->where('id', $blogId)
            ->first();
    }

    public function deleteBlog(int $blogId): bool|int
    {
        return Blog::query()->where('id', $blogId)
            ->delete();
    }
}
