<?php

namespace Tests\Feature;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class RoleSessionIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_admin_and_seller_can_stay_signed_in_together(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'admin-password',
            'is_admin' => true,
        ]);
        $seller = User::factory()->create([
            'email' => 'seller@example.com',
            'password' => 'seller-password',
        ]);

        Seller::create([
            'user_id' => $seller->id,
            'application_number' => 'DM-SEL-SESSION',
            'full_name' => $seller->name,
            'email' => $seller->email,
            'phone' => '9876543210',
            'shop_name' => 'Session Test Store',
            'shop_slug' => 'session-test-store',
            'business_type' => 'Individual',
            'primary_category' => 'Home',
            'address_line_1' => '123 Main Street',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'pincode' => '700001',
            'pan_number' => 'ABCDE1234F',
            'bank_account_name' => $seller->name,
            'bank_name' => 'Test Bank',
            'bank_account_number' => '1234567890',
            'ifsc_code' => 'SBIN0001234',
            'status' => 'approved',
        ]);

        Auth::guard('web')->login($customer);

        $this->post(route('seller.login.store'), [
            'email' => $seller->email,
            'password' => 'seller-password',
        ])->assertRedirect(route('vendor.dashboard'));

        $this->assertAuthenticatedAs($customer, 'web');
        $this->assertAuthenticatedAs($seller, 'seller');

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'admin-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($customer, 'web');
        $this->assertAuthenticatedAs($seller, 'seller');
        $this->assertAuthenticatedAs($admin, 'admin');

        $this->get(route('vendor.dashboard'))->assertOk();
        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($seller, 'seller');
        $this->assertAuthenticatedAs($customer, 'web');

        $this->post(route('seller.logout'))
            ->assertRedirect(route('seller.login'));

        $this->assertGuest('seller');
        $this->assertAuthenticatedAs($customer, 'web');
    }
}
