<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCommissionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_set_category_defaults_and_subcategory_overrides(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create([
            'name' => 'Electronics',
            'commission_percentage' => '5.25',
        ]);
        $inheritedSubcategory = $category->children()->create(['name' => 'Audio']);
        $customSubcategory = $category->children()->create([
            'name' => 'Accessories',
            'commission_percentage' => '2.50',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.commissions.index', ['category' => $category->id]))
            ->assertOk()
            ->assertSeeText('Electronics')
            ->assertSeeText('Audio')
            ->assertSee('placeholder="Inherit 5.25%"', false);

        $this->put(route('admin.commissions.update', $category), [
            'commission_percentage' => '8.50',
            'subcategories' => [
                $inheritedSubcategory->id => null,
                $customSubcategory->id => '3.75',
            ],
        ])->assertRedirect(route('admin.commissions.index', ['category' => $category->id]));

        $category->refresh();
        $inheritedSubcategory->refresh();
        $customSubcategory->refresh();

        $this->assertSame('8.50', $category->commission_percentage);
        $this->assertNull($inheritedSubcategory->commission_percentage);
        $this->assertSame(8.5, $inheritedSubcategory->effectiveCommissionPercentage());
        $this->assertSame(3.75, $customSubcategory->effectiveCommissionPercentage());
    }

    public function test_new_subcategory_inherits_parent_default_unless_an_override_is_entered(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.categories.store'), [
                'type' => 'category',
                'name' => 'Home',
                'commission_percentage' => '6.75',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Home')->firstOrFail();

        $this->get(route('admin.categories.create', [
            'type' => 'subcategory',
            'parent_id' => $category->id,
        ]))
            ->assertOk()
            ->assertSee('placeholder="6.75%"', false)
            ->assertSeeText('Leave blank to inherit Home');

        $this->post(route('admin.categories.store'), [
            'type' => 'subcategory',
            'parent_id' => $category->id,
            'name' => 'Lighting',
            'commission_percentage' => null,
        ])->assertRedirect(route('admin.categories.index'));

        $subcategory = Category::where('name', 'Lighting')->firstOrFail();
        $this->assertNull($subcategory->commission_percentage);
        $this->assertSame(6.75, $subcategory->effectiveCommissionPercentage());
    }
}
