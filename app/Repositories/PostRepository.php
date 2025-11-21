<?php
declare(strict_types=1);

namespace App\Repositories;


use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PostRepository
 * @package App\Repositories
 * @author Abdullahi Abdulkabir <abdullahiabdulkabir1@gmail.com>
 */
class PostRepository
{
    public function getAllPosts(int|null $blogId): LengthAwarePaginator
    {
        return Post::query()->with('blog')->when($blogId, fn($query) => $query
            ->where('blog_id', $blogId))
            ->orderBy('created_at', 'desc')
            ->latest()->paginate();
    }


    public function createPost(array $data): Builder|Model
    {
        return Post::query()->create($data);
    }

    public function createUserLike(array $data): Builder|Model
    {
        return Like::query()->firstOrCreate($data);
    }

    public function createUserComment(array $data): Builder|Model
    {
        return Comment::query()->create($data);
    }

    public function updatePost(int $postId, array $data): int|bool
    {
        return Post::query()->where('id', $postId)
            ->update($data);
    }

    public function getPost(int $postId): Builder|Model
    {
        return Post::query()->with(['author', 'blog', 'likes', 'comments'])->where('id', $postId)
            ->first();
    }

    public function deletePost(int $postId): bool|int
    {
        return Post::query()->where('id', $postId)
            ->delete();
    }
}
