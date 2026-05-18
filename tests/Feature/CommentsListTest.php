<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Database\Seeders\RoleSeeder;
use App\Models\Role;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Models\Comment;

class CommentsListTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_can_see_comments(): void
    {
        $this->seed(RoleSeeder::class);

        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('name', 'admin')->value('id'));

        $category = Category::factory()->create(['active' => true]);

        $post = Post::factory()->create([
            'created_by' => $admin->id,
            'category_id' => $category->id,
        ]);

        Comment::factory(10)->create([
            'post_id' => $post->id,
            'created_by' => $admin->id,
        ]);
        $reader = User::factory()->create();
        $reader->roles()->attach(Role::where('name', 'reader')->value('id'));

        $response = $this->actingAs($reader)->get('api/v1/category/'.$category->slug.'/posts/'.$post->slug.'/comments');
        $response->assertStatus(200);
        $response->assertJsonCount(10, 'data');
    }

    public function test_public_user_can_create_new_comments(): void
    {
        $this->seed(RoleSeeder::class);

        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('name', 'admin')->value('id'));

        $category = Category::factory()->create(['active' => true]);

        $post = Post::factory()->create([
            'created_by' => $admin->id,
            'category_id' => $category->id,
        ]);

        $reader = User::factory()->create();
        $reader->roles()->attach(Role::where('name', 'reader')->value('id'));

        $response = $this->actingAs($reader)->postJson('api/v1/category/'.$category->slug.'/posts/'.$post->slug.'/comments', [
            'text' => 'random text',
        ]);
        $response->assertStatus(201);
    }

    public function test_unregistered_user_cannot_see_comments(): void
    {
        $user = User::factory()->create();

        $category = Category::factory()->create(['active' => true]);

        $post = Post::factory()->create([
            'created_by' => $user->id,
            'category_id' => $category->id,
        ]);

        $response = $this->actingAs($user)->get('api/v1/category/'.$category->slug.'/posts/'.$post->slug.'/comments');
        $response->assertStatus(403);
    }
}

