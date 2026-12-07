<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Seller;
use App\Models\SellerCategoryRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VendorCategoryRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_vendor_can_send_a_new_category_request_and_view_its_status(): void
    {
        $seller = $this->createApprovedSeller();

        $this->actingAs($seller->user, 'seller')
            ->get(route('vendor.category-requests.index'))
            ->assertOk()
            ->assertSeeText('Request a category')
            ->assertSeeText('Category request');

        $this->post(route('vendor.category-requests.store'), [
            'name' => 'Handmade decor',
            'reason' => 'Decorative items made by hand.',
        ])->assertRedirect(route('vendor.category-requests.index'))
            ->assertSessionHas('status');

        $categoryRequest = SellerCategoryRequest::firstOrFail();
        $this->assertSame($seller->id, $categoryRequest->seller_id);
        $this->assertSame('pending', $categoryRequest->status);

        $this->get(route('vendor.category-requests.index'))
            ->assertOk()
            ->assertSeeText('Handmade decor')
            ->assertSeeText('Pending');
    }

    public function test_admin_can_approve_a_category_request_and_create_the_category(): void
    {
        $seller = $this->createApprovedSeller();
        $categoryRequest = $seller->categoryRequests()->create([
            'name' => 'Handmade decor',
            'reason' => 'Decorative items made by hand.',
        ]);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.category-requests.index'))
            ->assertOk()
            ->assertSeeText('Handmade decor')
            ->assertSeeText($seller->shop_name);

        $this->post(route('admin.category-requests.approve', $categoryRequest))
            ->assertRedirect(route('admin.category-requests.index'))
            ->assertSessionHas('status');

        $category = Category::where('name', 'Handmade decor')->firstOrFail();
        $this->assertSame(0.0, $category->effectiveCommissionPercentage());
        $this->assertDatabaseHas('seller_category_requests', [
            'id' => $categoryRequest->id,
            'status' => 'approved',
            'category_id' => $category->id,
            'reviewed_by' => $admin->id,
        ]);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Handmade decor',
        ]);
    }

    public function test_admin_can_reject_a_request_without_creating_a_category(): void
    {
        $seller = $this->createApprovedSeller();
        $categoryRequest = $seller->categoryRequests()->create([
            'name' => 'Handmade decor',
        ]);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.category-requests.reject', $categoryRequest))
            ->assertRedirect(route('admin.category-requests.index'));

        $this->assertDatabaseHas('seller_category_requests', [
            'id' => $categoryRequest->id,
            'status' => 'rejected',
            'reviewed_by' => $admin->id,
        ]);
        $this->assertDatabaseMissing('categories', ['name' => 'Handmade decor']);
    }

    public function test_vendor_cannot_request_an_existing_category_or_access_admin_review(): void
    {
        $seller = $this->createApprovedSeller();
        Category::create(['name' => 'Electronics']);

        $this->actingAs($seller->user, 'seller')
            ->from(route('vendor.category-requests.index'))
            ->post(route('vendor.category-requests.store'), [
                'name' => 'Electronics',
            ])
            ->assertRedirect(route('vendor.category-requests.index'))
            ->assertSessionHasErrors('name');

        $this->assertSame(0, SellerCategoryRequest::count());

        $this->get(route('admin.category-requests.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_vendor_product_list_shows_only_its_own_products_and_sidebar_options(): void
    {
        $seller = $this->createApprovedSeller();
        $category = Category::where('name', 'Home')->firstOrFail();
        $seller->products()->create([
            'category_id' => $category->id,
            'name' => 'Own product',
            'price' => '12.00',
            'stock' => 3,
        ]);

        $otherSeller = $this->createApprovedSeller();
        $otherSeller->products()->create([
            'category_id' => $category->id,
            'name' => 'Other seller product',
            'price' => '15.00',
            'stock' => 2,
        ]);

        $this->actingAs($seller->user, 'seller')
            ->get(route('vendor.products.index'))
            ->assertOk()
            ->assertSeeText('Own product')
            ->assertDontSeeText('Other seller product')
            ->assertSee(route('vendor.products.create'), false)
            ->assertSee(route('vendor.category-requests.index'), false);
    }

    private function createApprovedSeller(): Seller
    {
        $category = Category::firstOrCreate(['name' => 'Home']);
        $user = User::factory()->create(['is_admin' => false]);
        $unique = uniqid();

        return Seller::create([
            'user_id' => $user->id,
            'application_number' => 'DM-SEL-'.$unique,
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => '9876543210',
            'shop_name' => 'Seller Shop '.$unique,
            'shop_slug' => 'seller-shop-'.$unique,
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
    }
}
