<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class VendorProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_form_locks_the_seller_to_their_approved_category(): void
    {
        [$user, $category] = $this->createApprovedSeller();
        $subcategory = $category->children()->create(['name' => 'Lighting']);
        Category::create(['name' => 'Clothing']);

        $this->actingAs($user, 'seller')
            ->get(route('vendor.products.create'))
            ->assertOk()
            ->assertSeeText($category->name)
            ->assertSeeText($subcategory->name)
            ->assertSeeText('Step 1 of 6')
            ->assertDontSeeText('Clothing');
    }

    public function test_seller_can_create_product_in_their_assigned_category(): void
    {
        [$user, $category] = $this->createApprovedSeller();

        $this->actingAs($user, 'seller')
            ->post(route('vendor.products.store'), [
                'category_id' => $category->id,
                'name' => 'Brass diya set',
                'slug' => 'brass-diya-set',
                'short_description' => 'Handmade brass diya set.',
                'description' => 'Handcrafted brass lamps.',
                'product_type' => 'physical',
                'mrp' => '1500.00',
                'selling_price' => '1299.50',
                'gst_rate' => '18',
                'stock_quantity' => 12,
                'available_stock' => 10,
                'low_stock_threshold' => 2,
                'shipping_charge' => '0',
                'free_shipping' => '0',
                'return_eligible' => '1',
                'return_period_days' => 7,
                'image' => UploadedFile::fake()->image('brass-diya.png'),
                'variants' => [
                    [
                        'size' => 'Small',
                        'variant_sku' => 'DIYASET-SMALL',
                        'variant_price' => '1299.50',
                        'variant_stock' => 4,
                        'status' => 'active',
                    ],
                ],
            ])->assertRedirect(route('vendor.products.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('products', [
            'seller_id' => $user->seller->id,
            'category_id' => $category->id,
            'name' => 'Brass diya set',
            'status' => 'pending',
            'slug' => 'brass-diya-set',
            'price' => '1299.50',
            'mrp' => '1500.00',
            'stock_quantity' => 12,
            'available_stock' => 10,
            'commission_percentage' => '0.00',
        ]);
        $this->assertDatabaseHas('product_variants', [
            'sku' => 'DIYASET-SMALL',
            'stock' => 4,
        ]);

        $this->actingAs($user, 'seller')
            ->get(route('vendor.dashboard'))
            ->assertOk()
            ->assertSeeText('Brass diya set')
            ->assertSeeText('Your products');
    }

    public function test_seller_cannot_create_product_in_another_category(): void
    {
        [$user, $category] = $this->createApprovedSeller();
        $otherCategory = Category::create(['name' => 'Clothing']);

        $this->actingAs($user, 'seller')
            ->from(route('vendor.products.create'))
            ->post(route('vendor.products.store'), [
                'category_id' => $otherCategory->id,
                'name' => 'Other category product',
                'slug' => 'other-category-product',
                'description' => 'Product in a different category.',
                'product_type' => 'physical',
                'mrp' => '25.00',
                'selling_price' => '25.00',
                'gst_rate' => '0',
                'stock_quantity' => 1,
                'available_stock' => 1,
                'low_stock_threshold' => 0,
                'shipping_charge' => '0',
                'free_shipping' => '0',
                'return_eligible' => '1',
                'image' => UploadedFile::fake()->image('product.png'),
            ])
            ->assertRedirect(route('vendor.products.create'))
            ->assertSessionHasErrors('category_id');

        $this->assertSame(0, Product::count());
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    private function createApprovedSeller(): array
    {
        $category = Category::create(['name' => 'Home']);
        $user = User::factory()->create([
            'name' => 'Seller User',
            'is_admin' => false,
        ]);

        Seller::create([
            'user_id' => $user->id,
            'application_number' => 'DM-SEL-'.uniqid(),
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => '9876543210',
            'shop_name' => 'Seller Store',
            'shop_slug' => 'seller-store-'.uniqid(),
            'business_type' => 'Individual',
            'primary_category' => $category->name,
            'address_line_1' => '123 Main Street',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'pincode' => '700001',
            'pan_number' => 'ABCDE1234F',
            'bank_account_name' => $user->name,
            'bank_name' => 'Test Bank',
            'bank_account_number' => '1234567890',
            'ifsc_code' => 'SBIN0001234',
            'status' => 'approved',
        ]);

        return [$user, $category];
    }
}
