<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSellerApplicationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_seller_applications(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $seller = Seller::create($this->sellerApplication([
            'full_name' => 'Asha Sharma',
            'shop_name' => 'Asha Crafts',
        ]));

        $response = $this->actingAs($admin, 'admin')->get(route('admin.seller-applications'));

        $response->assertOk()
            ->assertSeeText('Seller requests')
            ->assertSeeText('Asha Sharma')
            ->assertSeeText('Asha Crafts')
            ->assertSeeText($seller->application_number)
            ->assertSee(route('admin.seller-applications.show', $seller), false)
            ->assertSeeText('Awaiting review');
    }

    public function test_admin_can_view_a_seller_application(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $seller = Seller::create($this->sellerApplication([
            'full_name' => 'Asha Sharma',
            'shop_name' => 'Asha Crafts',
        ]));

        $this->actingAs($admin, 'admin')
            ->get(route('admin.seller-applications.show', $seller))
            ->assertOk()
            ->assertSeeText('Applicant information')
            ->assertSeeText('Asha Sharma')
            ->assertSeeText('Asha Crafts')
            ->assertSeeText('Bank & payout details');
    }

    public function test_admin_can_approve_a_seller_with_an_adjusted_category_commission(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::create([
            'name' => 'Home',
            'commission_percentage' => '7.50',
        ]);
        $seller = Seller::create($this->sellerApplication([
            'primary_category' => $category->name,
        ]));

        $this->actingAs($admin, 'admin')
            ->get(route('admin.seller-applications'))
            ->assertOk()
            ->assertSee('data-default-commission="7.50"', false)
            ->assertSee('data-category="Home"', false);

        $this->post(route('admin.seller-applications.approve', $seller), [
            'commission_percentage' => '9.25',
        ])->assertRedirect(route('admin.seller-applications'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('sellers', [
            'id' => $seller->id,
            'status' => 'approved',
            'commission_percentage' => '9.25',
        ]);
    }

    public function test_admin_can_reject_a_pending_seller_application(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $seller = Seller::create($this->sellerApplication());

        $this->actingAs($admin, 'admin')
            ->post(route('admin.seller-applications.reject', $seller))
            ->assertRedirect(route('admin.seller-applications'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('sellers', [
            'id' => $seller->id,
            'status' => 'rejected',
            'commission_percentage' => null,
        ]);
    }

    public function test_admin_can_filter_seller_applications_by_search_and_status(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        Seller::create($this->sellerApplication([
            'full_name' => 'Asha Sharma',
            'shop_name' => 'Asha Crafts',
        ]));
        Seller::create($this->sellerApplication([
            'application_number' => 'DM-APP-APPROVED',
            'email' => 'approved@example.com',
            'phone' => '9876543211',
            'shop_name' => 'Approved Store',
            'shop_slug' => 'approved-store',
            'status' => 'approved',
        ]));

        $response = $this->actingAs($admin, 'admin')->get(route('admin.seller-applications', [
            'search' => 'Asha',
            'status' => 'pending',
        ]));

        $response->assertOk()
            ->assertSeeText('Asha Crafts')
            ->assertDontSeeText('Approved Store');
    }

    public function test_seller_applications_are_only_available_to_admins(): void
    {
        $this->get(route('admin.seller-applications'))->assertRedirect(route('admin.login'));

        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user, 'admin')
            ->get(route('admin.seller-applications'))
            ->assertForbidden();

        $seller = Seller::create($this->sellerApplication());

        $this->get(route('admin.seller-applications.show', $seller))
            ->assertForbidden();

        $this->post(route('admin.seller-applications.approve', $seller), [
            'commission_percentage' => '5.00',
        ])->assertForbidden();

        $this->post(route('admin.seller-applications.reject', $seller))
            ->assertForbidden();
    }

    /**
     * @return array<string, mixed>
     */
    private function sellerApplication(array $overrides = []): array
    {
        return array_merge([
            'application_number' => 'DM-APP-'.uniqid(),
            'full_name' => 'Test Seller',
            'email' => 'seller'.uniqid().'@example.com',
            'phone' => '9876543210',
            'shop_name' => 'Test Shop',
            'shop_slug' => 'test-shop-'.uniqid(),
            'business_type' => 'Individual',
            'primary_category' => 'Home',
            'address_line_1' => '123 Main Street',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'pincode' => '560001',
            'pan_number' => 'ABCDE1234F',
            'bank_account_name' => 'Test Seller',
            'bank_name' => 'Test Bank',
            'bank_account_number' => '1234567890',
            'ifsc_code' => 'TEST0001234',
            'status' => 'pending',
            'submitted_at' => now(),
        ], $overrides);
    }
}
