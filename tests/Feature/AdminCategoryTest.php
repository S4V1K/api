<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Database\Seeders\RoleSeeder;
use App\Models\Category;
use App\Models\Post;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_user_cannot_access_adding_category(): void
    {
        $response = $this->postJson('/api/v1/admin/category');

        $response->assertStatus(401);
    }

    public function test_non_admin_user_cannot_access_adding_category(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', 'editor')->value('id'));
        $response = $this->actingAs($user)->postJson('/api/v1/admin/category');

        $response->assertStatus(403);
    }

    public function test_saves_categories_successfully_with_valid_data(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', 'admin')->value('id'));

        $response = $this->actingAs($user)->postJson('/api/v1/admin/category', [
            'name' => 'category'
        ]);
        $response->assertStatus(422);

        $response = $this->actingAs($user)->postJson('/api/v1/admin/category', [
            'name' => 'category',
            'description' => 'Desc',
            'active' => true,
        ]);
        $response->assertStatus(201);
    }

    public function test_admin_can_delete_category(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', 'admin')->value('id'));

        $category = Category::factory()->create(['active' => true]);

        Post::factory(15)->create([
            'category_id' => $category->id,
            'created_by' => $user->id,
        ]);

        $response = $this->actingAs($user)->delete('/api/v1/admin/category/'.$category->slug);
        $response->assertStatus(200);

        $this->assertNull(Post::where('category_id', $category->id)->first());
    }
}

