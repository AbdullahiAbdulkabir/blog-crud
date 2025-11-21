<?php
declare(strict_types=1);

namespace App\Services;


use App\Models\Blog;
use App\Models\User;
use App\Repositories\BlogRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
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
class BlogService
{
    public function __construct(private readonly BlogRepository $blogRepository)
    {
    }

    public function list(int|null $perPage): LengthAwarePaginator
    {
        return $this->blogRepository->getAllBlogs($perPage);
    }

    public function get(int $blogId): Builder|Model
    {
        return $this->blogRepository->getBlog($blogId);
    }

    public function create(array $data): Blog
    {
        $data = $this->uploadImage($data);

        return $this->blogRepository->createBlog($data);
    }

    public function update(int $blogId, array $data): int|bool
    {
        $data = $this->uploadImage($data);
        return $this->blogRepository->updateBlog($blogId, $data);
    }

    public function delete(int $blogId): int|bool
    {
        return $this->blogRepository->deleteBlog($blogId);
    }

    private function user(): User
    {
        return User::first(); //assume logged in user
    }

    /**
     * @param array $data
     * @return array
     */
    private function uploadImage(array $data): array
    {
        if (isset($data['image'])) {
            $baseName = $data['title'];
            $imageName = "{$baseName}_image." . $data['image']->getClientOriginalExtension();
            $imagePath = $data['image']->storeAs('blog/images', $imageName, 'public');
            $data['image_url'] = Storage::url($imagePath);
            unset($data['image']);
        }

        $data['slug'] = Str::slug($data['title']) . '-' . Str::random(6);
        $data['user_id'] = $this->user()->id;
        return $data;
    }
}
