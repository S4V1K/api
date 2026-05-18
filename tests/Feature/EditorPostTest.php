<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Category;
use Database\Seeders\RoleSeeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Post;

class EditorPostTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_cannot_access_adding_post(): void
    {
        $category = Category::factory()->create(['active' => true]);
        $response = $this->postJson('/api/v1/editor/category/'.$category->slug.'/posts');

        $response->assertStatus(401);
    }

    public function test_non_admin_user_cannot_access_adding_tour(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', 'reader')->value('id'));
        $category = Category::factory()->create();
        $response = $this->actingAs($user)->postJson('api/v1/editor/category/'.$category->slug.'/posts');

        $response->assertStatus(403);
    }

    public function test_editor_user_can_create_with_valid_data(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', 'editor')->value('id'));
        $category = Category::factory()->create(['active' => true]);
        $response = $this->actingAs($user)->postJson('api/v1/editor/category/'.$category->slug.'/posts', [
            'title' => 'title',
            'text' => 'text',
        ]);

        $response->assertStatus(201);
        $response->assertJsonFragment(['title' => 'title']);
    }

    public function test_admin_and_editor_can_edit_with_valid_data(): void
    {
        $this->seed(RoleSeeder::class);
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('name', 'admin')->value('id'));

        $editor = User::factory()->create();
        $editor->roles()->attach(Role::where('name', 'editor')->value('id'));

        $category = Category::factory()->create(['active' => true]);
        $post = Post::factory()->create([
            'category_id' => $category->id,
            'created_by' => $editor->id,
        ]);
        $response = $this->actingAs($editor)->putJson('api/v1/editor/category/'.$category->slug.'/posts/'.$post->slug, [
            'title' => 'title',
            'text' => 'text',
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['title' => 'title']);

        $response = $this->actingAs($admin)->putJson('api/v1/editor/category/'.$category->slug.'/posts/'.$post->slug, [
            'title' => 'title22',
            'text' => 'text',
        ]);
        $response->assertStatus(200);
        $response->assertJsonFragment(['title' => 'title22']);
    }

    public function test_admin_can_delete_any_posts(): void
    {
        $this->seed(RoleSeeder::class);

        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('name', 'admin')->value('id'));

        $editor = User::factory()->create();
        $editor->roles()->attach(Role::where('name', 'editor')->value('id'));

        $dummyUser = User::factory()->create();

        $category = Category::factory()->create(['active' => true]);
        $post = Post::factory()->create([
            'category_id' => $category->id,
            'created_by' => $dummyUser->id,
        ]);

        $response = $this->actingAs($editor)->delete('api/v1/editor/category/'.$category->slug.'/posts/'.$post->slug);
        $response->assertStatus(403);

        $response = $this->actingAs($admin)->delete('api/v1/editor/category/'.$category->slug.'/posts/'.$post->slug);
        $response->assertStatus(200);
    }

    public function test_admin_can_create_in_inactive_category(): void
    {
        $this->seed(RoleSeeder::class);

        $admin = User::factory()->create();
        $admin->roles()->attach(Role::where('name', 'admin')->value('id'));

        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->postJson('api/v1/editor/category/'.$category->slug.'/posts', [
            'title' => 'title22',
            'text' => 'text',
        ]);

        $response->assertStatus(201);
        $response->assertJsonFragment(['title' => 'title22']);
    }
}

