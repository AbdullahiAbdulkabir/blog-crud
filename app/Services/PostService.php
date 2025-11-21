<?php
declare(strict_types=1);

namespace App\Services;


use App\Models\Post;
use App\Models\User;
use App\Repositories\PostRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Class PostService
 * @package App\Services
 * @author Abdullahi Abdulkabir <abdullahiabdulkabir1@gmail.com>
 */
class PostService
{
    public function __construct(private readonly PostRepository $postRepository)
    {
    }

    public function list(int|null $blogId): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->postRepository->getAllPosts($blogId);
    }

    public function like(int $postId): Builder|Model
    {
        $data = [
            'post_id' => $postId,
            'user_id' => $this->user()->id,
        ];

        return $this->postRepository->createUserLike($data);
    }

    public function comment(int $postId, array $data): Builder|Model
    {
        $data['post_id'] = $postId;
        $data['user_id'] = $this->user()->id;

        return $this->postRepository->createUserComment($data);
    }

    public function get(int $postId): Builder|Model
    {
        return $this->postRepository->getPost($postId);
    }

    public function create(array $data): Builder|Model
    {
        $data = $this->uploadImage($data);

        return $this->postRepository->createPost($data);
    }

    public function update(int $postId, array $data): int|bool
    {
        $data = $this->uploadImage($data);

        return $this->postRepository->updatePost($postId, $data);
    }

    public function delete(int $postId): int|bool
    {
        return $this->postRepository->deletePost($postId);
    }

    private function uploadImage(array $data): array
    {
        if (isset($data['image'])) {
            $baseName = $data['title'];
            $imageName = "{$baseName}_image." . $data['image']->getClientOriginalExtension();
            $imagePath = $data['image']->storeAs('post/images', $imageName, 'public');
            $data['image_url'] = Storage::url($imagePath);
            unset($data['image']);
        }

        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(6);
        $data['user_id'] = $this->user()->id;
        return $data;
    }

    private function user(): User
    {
        return User::first(); //assume logged in user
    }
}
