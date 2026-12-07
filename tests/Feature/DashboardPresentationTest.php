<?php

namespace Tests\Feature;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_its_operational_sections_and_controls(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeText('Store overview')
            ->assertSeeText('Recent orders')
            ->assertSee('mobileOrderSearch', false)
            ->assertSee('sidebarToggleButton', false)
            ->assertSee('data-period="7"', false);
    }

    public function test_vendor_dashboard_renders_inventory_and_order_controls(): void
    {
        $user = User::factory()->create([
            'name' => 'Vendor User',
            'is_admin' => false,
        ]);
        Seller::create([
            'user_id' => $user->id,
            'application_number' => 'DM-SEL-DASHBOARD',
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => '9876543210',
            'shop_name' => 'Vendor Test Shop',
            'shop_slug' => 'vendor-test-shop',
            'business_type' => 'Individual',
            'primary_category' => 'Home',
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

        $this->actingAs($user, 'seller')
            ->get(route('vendor.dashboard'))
            ->assertOk()
            ->assertSeeText('Vendor dashboard')
            ->assertSeeText('Vendor User')
            ->assertSeeText('Needs attention')
            ->assertSeeText('Orders to fulfil')
            ->assertSee('mobileOrderSearch', false)
            ->assertSee('sidebarToggleButton', false);
    }
}
