<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_product_stays_private_until_admin_edits_and_publishes_it(): void
    {
        Storage::fake('public');
        [$seller, $category] = $this->createApprovedSeller();
        $category->update(['commission_percentage' => 10]);

        $this->actingAs($seller->user, 'seller')
            ->post(route('vendor.products.store'), $this->productData($category, [
                'image' => UploadedFile::fake()->image('product.png'),
                'variants' => [
                    [
                        'attribute_set' => 'Size',
                        'size' => 'Small',
                        'variant_sku' => 'TEST-PRODUCT-1-S',
                        'variant_price' => '100.00',
                        'variant_stock' => 4,
                        'status' => 'active',
                    ],
                ],
            ]))
            ->assertRedirect(route('vendor.products.index'));

        $product = Product::firstOrFail();
        $this->assertSame('pending', $product->status);
        $this->assertSame(10.0, (float) $product->commission_percentage);
        Storage::disk('public')->assertExists($product->image_path);
        $variant = $product->variants()->firstOrFail();

        $this->get(route('products'))
            ->assertOk()
            ->assertDontSeeText($product->name);
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSeeText($product->name);
        $this->get(route('product.details', ['slug' => $product->slug]))
            ->assertNotFound();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSeeText('Pricing & tax management')
            ->assertSeeText('Save & publish')
            ->assertSeeText($seller->shop_name);

        $editedData = $this->productData($category, [
            'name' => 'Admin approved product',
            'slug' => 'admin-approved-product',
            'description' => 'Admin reviewed product information.',
            'mrp' => '1200.00',
            'selling_price' => '950.00',
            'variants' => [
                [
                    'id' => $variant->id,
                    'attribute_set' => 'Size',
                    'size' => 'Medium',
                    'variant_sku' => 'TEST-PRODUCT-1-M',
                    'variant_price' => '950.00',
                    'variant_stock' => 6,
                    'status' => 'active',
                ],
            ],
            'decision' => 'publish',
        ]);
        unset($editedData['image']);

        $this->put(route('admin.products.update', $product), $editedData)
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status');

        $product->refresh();
        $this->assertSame('approved', $product->status);
        $this->assertSame($admin->id, $product->reviewed_by);
        $this->assertNotNull($product->published_at);
        $this->assertEquals(95, $product->commission_amount);
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $product->id,
            'sku' => 'TEST-PRODUCT-1-M',
            'attributes' => json_encode(['set' => 'Size', 'size' => 'Medium']),
        ]);

        $this->get(route('products'))
            ->assertOk()
            ->assertSeeText('Admin approved product');
        $this->get('http://shop.example.test:8080/products')
            ->assertOk()
            ->assertSee('http://shop.example.test:8080/storage/'.$product->image_path, false);
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Admin approved product');
        $this->get(route('product.details', ['slug' => $product->slug]))
            ->assertOk()
            ->assertSeeText('Admin reviewed product information.');
    }

    public function test_admin_can_reject_a_pending_product_without_exposing_it_publicly(): void
    {
        [$seller, $category] = $this->createApprovedSeller();
        $product = $seller->products()->create([
            'category_id' => $category->id,
            'name' => 'Pending listing',
            'slug' => 'pending-listing',
            'price' => '25.00',
            'mrp' => '25.00',
            'stock' => 1,
            'stock_quantity' => 1,
            'available_stock' => 1,
            'image_path' => 'products/pending.png',
            'status' => 'pending',
        ]);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.products.reject', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'rejected',
            'reviewed_by' => $admin->id,
        ]);

        $this->get(route('products'))
            ->assertDontSeeText('Pending listing');
    }

    public function test_admin_can_add_a_product_that_is_published_immediately(): void
    {
        Storage::fake('public');
        $category = Category::create([
            'name' => 'Home',
            'commission_percentage' => 8,
        ]);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.products.create'))
            ->assertOk()
            ->assertSeeText('Step 1 of 6')
            ->assertSeeText('Products added by admins are published when saved.')
            ->assertSeeText('Save product');

        $data = $this->productData($category, [
            'name' => 'Admin created diya',
            'slug' => 'admin-created-diya',
            'sku' => 'ADMIN-DIYA-1',
            'image' => UploadedFile::fake()->image('admin-diya.png'),
        ]);

        $this->post(route('admin.products.store'), $data)
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status', 'Admin created diya has been added and published.');

        $product = Product::where('slug', 'admin-created-diya')->firstOrFail();
        $this->assertNull($product->seller_id);
        $this->assertSame('approved', $product->status);
        $this->assertSame($admin->id, $product->reviewed_by);
        $this->assertNotNull($product->published_at);
        $this->assertSame(8.0, (float) $product->commission_percentage);
        Storage::disk('public')->assertExists($product->image_path);

        $this->get(route('products'))
            ->assertOk()
            ->assertSeeText('Admin created diya');
        $this->get(route('product.details', ['slug' => $product->slug]))
            ->assertOk()
            ->assertSeeText('Full product description.');
    }

    public function test_product_review_routes_are_restricted_to_admins(): void
    {
        $this->get(route('admin.products.index'))
            ->assertRedirect(route('admin.login'));

        $sellerUser = User::factory()->create();
        $this->actingAs($sellerUser, 'seller')
            ->get(route('admin.products.index'))
            ->assertRedirect(route('admin.login'));
    }

    private function createApprovedSeller(): array
    {
        $category = Category::create([
            'name' => 'Home',
            'commission_percentage' => 10,
        ]);
        $user = User::factory()->create(['is_admin' => false]);
        $seller = Seller::create([
            'user_id' => $user->id,
            'application_number' => 'DM-SEL-'.uniqid(),
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => '9876543210',
            'shop_name' => 'Review Test Shop',
            'shop_slug' => 'review-test-shop-'.uniqid(),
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

        return [$seller, $category];
    }

    private function productData(Category $category, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Test vendor product',
            'slug' => 'test-vendor-product',
            'category_id' => $category->id,
            'short_description' => 'A good quality product.',
            'description' => 'Full product description.',
            'brand' => 'Divya',
            'product_type' => 'physical',
            'sku' => 'TEST-PRODUCT-1',
            'mrp' => '120.00',
            'selling_price' => '100.00',
            'cost_price' => '60.00',
            'gst_rate' => '18',
            'stock_quantity' => 12,
            'available_stock' => 10,
            'low_stock_threshold' => 2,
            'shipping_weight' => '0.500',
            'length' => '10',
            'width' => '8',
            'height' => '3',
            'shipping_class' => 'standard',
            'shipping_charge' => '0',
            'free_shipping' => '0',
            'return_eligible' => '1',
            'return_period_days' => 7,
            'delivery_restrictions' => '',
        ], $overrides);
    }
}
