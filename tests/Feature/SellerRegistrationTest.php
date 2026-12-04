<?php

namespace Tests\Feature;

use App\Http\Controllers\SellerRegistrationController;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SellerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_join_form_uses_top_level_database_categories_and_hides_store_handle(): void
    {
        $category = Category::create(['name' => 'Kitchen & Home']);
        $category->children()->create(['name' => 'Cookware']);

        $this->get(route('seller.join'))
            ->assertOk()
            ->assertSeeText('Primary Product Category')
            ->assertSeeText('Kitchen & Home')
            ->assertDontSee('value="Cookware"', false)
            ->assertDontSee('Store URL Handle')
            ->assertDontSee('Store Handle')
            ->assertDontSee('name="shop_slug"', false);
    }

    public function test_seller_can_choose_a_database_category_without_entering_a_store_handle(): void
    {
        $category = Category::create(['name' => 'Kitchen & Home']);

        $this->postJson(route('seller.join.validate-step'), [
            'step' => 2,
            'shop_name' => 'Kitchen Store',
            'business_type' => SellerRegistrationController::BUSINESS_TYPES[0],
            'primary_category' => $category->name,
        ])
            ->assertOk()
            ->assertJsonPath('ok', true);
    }

    public function test_store_handle_is_generated_from_shop_name_when_application_is_submitted(): void
    {
        $category = Category::create(['name' => 'Kitchen & Home']);

        $this->post(route('seller.join.store'), [
            'full_name' => 'Test Seller',
            'email' => 'test-seller@example.com',
            'phone' => '9876543210',
            'password' => 'SecurePassword123',
            'password_confirmation' => 'SecurePassword123',
            'shop_name' => 'Kitchen Store',
            'business_type' => SellerRegistrationController::BUSINESS_TYPES[0],
            'primary_category' => $category->name,
            'address_line_1' => '123 Main Street',
            'city' => 'Kolkata',
            'state' => 'West Bengal',
            'pincode' => '700001',
            'pan_number' => 'ABCDE1234F',
            'bank_account_name' => 'Test Seller',
            'bank_name' => 'Test Bank',
            'bank_account_number' => '1234567890',
            'bank_account_number_confirmation' => '1234567890',
            'ifsc_code' => 'SBIN0001234',
            'agree_terms' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('sellers', [
            'email' => 'test-seller@example.com',
            'shop_slug' => 'kitchen-store',
            'primary_category' => 'Kitchen & Home',
        ]);

        $user = User::where('email', 'test-seller@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('SecurePassword123', $user->password));
        $this->assertNotSame('SecurePassword123', $user->password);
    }
}
