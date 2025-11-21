<?php

namespace Database\Factories;

use App\Models\Blog;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $title = $this->faker->sentence(6),
            'blog_id' => Blog::factory(),
            'user_id' => User::factory(),
            'slug' => Str::slug($title) . '-' . Str::random(6),
            'body' => $this->faker->paragraphs(3, true),
            'image_url' => $this->faker->url(),
        ];
    }
}
