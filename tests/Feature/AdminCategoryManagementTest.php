<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_edit_categories_and_subcategories(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin, 'admin');

        $this->post(route('admin.categories.store'), [
            'type' => 'category',
            'name' => 'Home',
            'description' => 'Home products',
            'image' => UploadedFile::fake()->image('home.png'),
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Home')->firstOrFail();
        $categoryImagePath = $category->image_path;
        $this->assertNotNull($categoryImagePath);
        Storage::disk('public')->assertExists($categoryImagePath);

        $this->post(route('admin.categories.store'), [
            'type' => 'subcategory',
            'parent_id' => $category->id,
            'name' => 'Lighting',
            'description' => 'Lamps and lighting',
            'image' => UploadedFile::fake()->image('lighting.png'),
        ])->assertRedirect(route('admin.categories.index'));

        $subcategory = Category::where('name', 'Lighting')->firstOrFail();
        $subcategoryImagePath = $subcategory->image_path;
        $this->assertNotNull($subcategoryImagePath);
        Storage::disk('public')->assertExists($subcategoryImagePath);
        $this->assertSame($category->id, $subcategory->parent_id);

        $this->put(route('admin.categories.update', $subcategory), [
            'name' => 'Indoor lighting',
            'description' => 'Lighting for indoor spaces',
            'parent_id' => $category->id,
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $subcategory->id,
            'name' => 'Indoor lighting',
            'parent_id' => $category->id,
            'image_path' => $subcategoryImagePath,
        ]);

        $this->put(route('admin.categories.update', $subcategory), [
            'name' => 'Indoor lighting',
            'parent_id' => $category->id,
            'image' => UploadedFile::fake()->image('indoor-lighting.png'),
        ])->assertRedirect(route('admin.categories.index'));

        $subcategory->refresh();
        $this->assertNotSame($subcategoryImagePath, $subcategory->image_path);
        Storage::disk('public')->assertMissing($subcategoryImagePath);
        Storage::disk('public')->assertExists($subcategory->image_path);
        $replacementImagePath = $subcategory->image_path;

        $this->put(route('admin.categories.update', $subcategory), [
            'name' => 'Indoor lighting',
            'parent_id' => $category->id,
            'remove_image' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $subcategory->refresh();
        $this->assertNull($subcategory->image_path);
        Storage::disk('public')->assertMissing($replacementImagePath);
    }

    public function test_deleting_a_category_soft_deletes_active_subcategories_and_records_can_be_restored(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create(['name' => 'Home']);
        $subcategory = $category->children()->create(['name' => 'Lighting']);

        $this->actingAs($admin, 'admin')
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSoftDeleted('categories', ['id' => $category->id]);
        $this->assertSoftDeleted('categories', ['id' => $subcategory->id]);
        $this->assertDatabaseCount('categories', 2);

        $this->patch(route('admin.categories.restore', $category))
            ->assertRedirect(route('admin.categories.index', ['trashed' => 1]));

        $this->assertNotSoftDeleted('categories', ['id' => $category->id]);
        $this->assertSoftDeleted('categories', ['id' => $subcategory->id]);

        $this->patch(route('admin.categories.restore', $subcategory))
            ->assertRedirect(route('admin.categories.index', ['trashed' => 1]));

        $this->assertNotSoftDeleted('categories', ['id' => $subcategory->id]);
    }

    public function test_admin_category_pages_are_protected_and_show_the_hierarchy(): void
    {
        $this->get(route('admin.categories.index'))
            ->assertRedirect(route('admin.login'));

        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user, 'admin')
            ->get(route('admin.categories.index'))
            ->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $parent = Category::create(['name' => 'Electronics']);
        $parent->children()->create(['name' => 'Audio']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSeeText('Categories')
            ->assertSeeText('Electronics')
            ->assertSeeText('Audio')
            ->assertSeeText('Recently deleted');
    }

    public function test_admin_can_filter_categories_by_type_and_parent_and_search_results(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $electronics = Category::create(['name' => 'Electronics']);
        $electronics->children()->createMany([
            ['name' => 'Audio'],
            ['name' => 'Lighting'],
        ]);
        $home = Category::create(['name' => 'Home']);
        $home->children()->create(['name' => 'Furniture']);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.categories.index', ['type' => 'category']))
            ->assertOk()
            ->assertSeeText('Electronics')
            ->assertSeeText('Home')
            ->assertDontSeeText('Audio')
            ->assertDontSeeText('Furniture');

        $this->get(route('admin.categories.index', [
            'type' => 'subcategory',
            'parent_id' => $electronics->id,
            'search' => 'Audio',
        ]))
            ->assertOk()
            ->assertSeeText('Audio')
            ->assertDontSeeText('Lighting')
            ->assertDontSeeText('Furniture')
            ->assertSee('value="subcategory" selected', false)
            ->assertSee('value="'.$electronics->id.'" selected', false)
            ->assertSee('value="Audio"', false);
    }
}
