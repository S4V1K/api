<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Category;
use App\Models\User;

class CategoriesListTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_list_returns_paginated_data_correctly(): void
    {
        Category::factory(16)->create(['active' => true]);

        $response = $this->get('/api/v1/category');

        $response->assertStatus(200);
        $response->assertJsonCount(15, 'data');
        $response->assertJsonPath('meta.last_page', 2);
    }

    public function test_categories_list_shows_only_active_records(): void
    {
        $publicCategory = Category::factory()->create(['active' => true]);
        Category::factory()->create(['active' => false]);

        $response = $this->get('/api/v1/category');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.name', $publicCategory->name);
    }

    public function test_categories_list_sorts_by_name_correctly(): void
    {
        $laterCategory = Category::factory()->create([
            'name' => 'Xzibit',
            'active' => true
        ]);

        $earlierCategory = Category::factory()->create([
            'name' => 'Avon',
            'active' => true
        ]);

        $middleCategory = Category::factory()->create([
            'name' => 'Bubble',
            'active' => true
        ]);

        $response = $this->get('/api/v1/category?sortOrder=asc');

        $response->assertStatus(200);
        $response->assertJsonPath('data.0.slug', $earlierCategory->slug->toString());
        $response->assertJsonPath('data.1.slug', $middleCategory->slug->toString());
        $response->assertJsonPath('data.2.slug', $laterCategory->slug->toString());
    }

    public function test_categories_list_filter_by_slug(): void
    {
        $laterCategory = Category::factory()->create([
            'name' => 'Xzibit',
            'active' => true
        ]);

        $earlierCategory = Category::factory()->create([
            'name' => 'Avon',
            'active' => true
        ]);

        $response = $this->get('/api/v1/category?name=av');

        $response->assertStatus(200);
        $response->assertJsonPath('data.0.slug', $earlierCategory->slug->toString());
        $response->assertJsonMissing(['slug' => $laterCategory->slug->toString()]);
    }

}

