<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_login_and_registration_forms_render(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('login.store'))
            ->assertSee('name="email"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee(route('register.store'))
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_account_page_requires_login_and_displays_customer_details_and_logout(): void
    {
        $this->get(route('account'))
            ->assertRedirect(route('login'));

        $user = User::factory()->create([
            'name' => 'Account Customer',
            'email' => 'account@example.com',
            'phone' => '9876543210',
        ]);

        $this->actingAs($user)
            ->get(route('account'))
            ->assertOk()
            ->assertSee('Account Customer')
            ->assertSee('account@example.com')
            ->assertSee('9876543210')
            ->assertSee('Personal Information')
            ->assertSee(route('logout'));

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('account'))
            ->assertDontSee(route('logout'));
    }

    public function test_a_customer_can_register_and_is_signed_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'phone' => '9876543210',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'terms' => '1',
        ]);

        $user = User::where('email', 'customer@example.com')->firstOrFail();

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user, 'web');
        $this->assertSame('9876543210', $user->phone);
        $this->assertTrue(Hash::check('secure-password', $user->password));
    }

    public function test_registration_requires_valid_unique_credentials_and_terms(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Test Customer',
                'email' => 'existing@example.com',
                'phone' => '123',
                'password' => 'secure-password',
                'password_confirmation' => 'different-password',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['email', 'phone', 'password', 'terms']);
    }

    public function test_a_customer_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'secure-password',
        ]);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'secure-password',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user, 'web');

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest('web');
    }

    public function test_invalid_credentials_do_not_sign_in_and_admins_cannot_use_customer_login(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'secure-password',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'admin-password',
            'is_admin' => true,
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $admin->email,
                'password' => 'admin-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest('web');
    }
}
