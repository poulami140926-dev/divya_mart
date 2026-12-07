<?php

namespace Tests\Feature;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SellerAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_seller_can_sign_in_and_view_the_vendor_dashboard(): void
    {
        $user = $this->createSeller('approved');

        $this->post(route('seller.login.store'), [
            'email' => $user->email,
            'password' => 'seller-password',
        ])->assertRedirect(route('vendor.dashboard'));

        $this->assertAuthenticatedAs($user, 'seller');
        $this->assertTrue(Hash::check('seller-password', $user->fresh()->password));
        $this->assertNotSame('seller-password', $user->fresh()->password);

        $this->get(route('vendor.dashboard'))
            ->assertOk()
            ->assertSeeText($user->name);
    }

    public function test_pending_sellers_cannot_sign_in_or_access_the_vendor_dashboard(): void
    {
        $user = $this->createSeller('pending');

        $this->get(route('seller.login'))->assertOk();
        $this->post(route('seller.login.store'), [
            'email' => $user->email,
            'password' => 'seller-password',
        ])->assertRedirect(route('seller.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest('seller');

        $this->actingAs($user, 'seller')
            ->get(route('vendor.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_accounts_cannot_use_seller_sign_in(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin-seller-login@example.com',
            'password' => 'admin-password',
            'is_admin' => true,
        ]);

        $this->get(route('seller.login'))->assertOk();
        $this->post(route('seller.login.store'), [
            'email' => $admin->email,
            'password' => 'admin-password',
        ])->assertRedirect(route('seller.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest('seller');
    }

    public function test_guests_are_redirected_to_seller_sign_in_and_sellers_can_sign_out(): void
    {
        $this->get(route('vendor.dashboard'))
            ->assertRedirect(route('seller.login'));

        $user = $this->createSeller('approved');
        $this->actingAs($user, 'seller')
            ->post(route('seller.logout'))
            ->assertRedirect(route('seller.login'));

        $this->assertGuest('seller');
    }

    private function createSeller(string $status): User
    {
        $email = 'seller-'.uniqid().'@example.com';
        $user = User::factory()->create([
            'name' => 'Test Seller',
            'email' => $email,
            'password' => 'seller-password',
            'is_admin' => false,
        ]);
        $unique = uniqid();

        Seller::create([
            'user_id' => $user->id,
            'application_number' => 'DM-SEL-'.$unique,
            'full_name' => $user->name,
            'email' => $email,
            'phone' => '9876543210',
            'shop_name' => 'Test Seller Store',
            'shop_slug' => 'test-seller-'.$unique,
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
            'status' => $status,
        ]);

        return $user;
    }
}
