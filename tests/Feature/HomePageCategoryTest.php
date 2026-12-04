<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_database_categories_and_their_images_in_six_mobile_columns(): void
    {
        $category = Category::create([
            'name' => 'Mobile Gadgets',
            'image_path' => 'categories/mobile-gadgets.jpg',
        ]);
        Category::create([
            'name' => 'Phone Cases',
            'parent_id' => $category->id,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Mobile Gadgets')
            ->assertSee('storage/categories/mobile-gadgets.jpg')
            ->assertSee('class="col-2 col-md-2"', false)
            ->assertSeeText('Phone Cases');
    }
}
