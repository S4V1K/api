<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;

class PostListTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_list_by_category_slug_returns_correct_posts(): void
    {
        $category = Category::factory()->create(['active' => true]);
        $user = User::factory()->create();

        $post = Post::factory()->create([
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->get('api/v1/category/'.$category->slug.'/posts');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['slug' => $post->slug]);
    }

    public function test_post_list_right_user_shows(): void
    {
        $category = Category::factory()->create(['active' => true]);
        $user = User::factory()->create();

        Post::factory()->create([
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->get('api/v1/category/'.$category->slug.'/posts');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['created_by' => $user->nickname]);
    }

    public function test_post_list_returns_paginated_data_correctly(): void
    {
        $category = Category::factory()->create(['active' => true]);
        $user = User::factory()->create();

        Post::factory(20)->create([
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->get('api/v1/category/'.$category->slug.'/posts');

        $response->assertStatus(200);
        $response->assertJsonCount(15, 'data');
        $response->assertJsonPath('meta.last_page', 2);
    }

    public function test_post_list_returns_sorted_data_correctly(): void
    {
        $category = Category::factory()->create(['active' => true]);
        $user = User::factory()->create();

        $laterPost = Post::factory()->create([
            'title' => 'Bordeaux',
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        $earlierPost = Post::factory()->create([
            'title' => 'Avon',
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->get('api/v1/category/'.$category->slug.'/posts?sortBy=title&sortOrder=asc');

        $response->assertStatus(200);
        $response->assertJsonPath('data.0.slug', $earlierPost->slug->toString());
        $response->assertJsonPath('data.1.slug', $laterPost->slug->toString());
    }

    public function test_post_list_returns_filtered_data_by_nickname_correctly(): void
    {
        $category = Category::factory()->create(['active' => true]);
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        Post::factory()->create([
            'created_by' => $firstUser->id,
            'category_id' => $category->id,
        ]);

        Post::factory()->create([
            'created_by' => $secondUser->id,
            'category_id' => $category->id,
        ]);

        $response = $this->get('api/v1/category/'.$category->slug.'/posts?username='.$firstUser->nickname);

        $response->assertStatus(200);
        $response->assertJsonPath('data.0.created_by', $firstUser->nickname);
        $response->assertJsonMissing(['created_by' => $secondUser->nickname]);
    }

    public function test_post_list_returns_filtered_data_by_title_correctly(): void
    {
        $category = Category::factory()->create(['active' => true]);
        $user = User::factory()->create();

        $firstPost = Post::factory()->create([
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        $secondPost = Post::factory()->create([
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->get('api/v1/category/'.$category->slug.'/posts?title='.$firstPost->title);

        $response->assertStatus(200);
        $response->assertJsonMissing(['slug' => $secondPost->title]);
        $response->assertJsonPath('data.0.created_by', $user->nickname);
    }

    public function test_post_list_returns_sorted_and_filtered_data(): void
    {
        $category = Category::factory()->create(['active' => true]);
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        $laterPost = Post::factory()->create([
            'title' => 'Bordeaux',
            'created_by' => $firstUser->id,
            'category_id' => $category->id,
        ]);

        $earlierPost = Post::factory()->create([
            'title' => 'Avon',
            'created_by' => $firstUser->id,
            'category_id' => $category->id,
        ]);

        Post::factory()->create([
            'title' => 'Abcd',
            'created_by' => $secondUser->id,
            'category_id' => $category->id,
        ]);
        $response = $this->get('api/v1/category/'.$category->slug.'/posts?sortBy=title&sortOrder=asc&username='.$firstUser->nickname);

        $response->assertStatus(200);
        $response->assertJsonPath('data.0.slug', $earlierPost->slug->toString());
        $response->assertJsonPath('data.1.slug', $laterPost->slug->toString());
        $response->assertJsonMissing(['created_by' => $secondUser->nickname]);
    }


    public function test_user_cannot_see_inactive_category(): void
    {
        $category = Category::factory()->create([
            'active' => false,
        ]);
        $user = User::factory()->create();
        Post::factory(10)->create([
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($user)->get('/api/v1/category/'.$category->slug.'/posts');

        $response->assertStatus(403);
    }
}

