<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryBrowserTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_page_updates_the_subcategory_panel_for_the_selected_category(): void
    {
        $firstCategory = Category::create(['name' => 'Audio']);
        Category::create([
            'name' => 'Headphones',
            'parent_id' => $firstCategory->id,
        ]);

        $selectedCategory = Category::create(['name' => 'Home Appliances']);
        Category::create([
            'name' => 'Kitchen Appliances',
            'parent_id' => $selectedCategory->id,
        ]);

        $this->get(route('categories', ['category' => $selectedCategory->id]))
            ->assertOk()
            ->assertSee('<h2>Home Appliances</h2>', false)
            ->assertSeeText('Kitchen Appliances')
            ->assertSee('class="category-browser-item is-active"', false);
    }

    public function test_header_shows_five_database_categories_and_the_others_link_opens_category_page(): void
    {
        foreach (range(1, 6) as $number) {
            Category::create(['name' => sprintf('Nav Category %02d', $number)]);
        }

        $this->get(route('products'))
            ->assertOk()
            ->assertSeeText('Nav Category 01')
            ->assertSeeText('Nav Category 02')
            ->assertSeeText('Nav Category 03')
            ->assertSeeText('Nav Category 04')
            ->assertSeeText('Nav Category 05')
            ->assertDontSeeText('Nav Category 06')
            ->assertSee('href="' . route('categories') . '"', false);
    }
}
