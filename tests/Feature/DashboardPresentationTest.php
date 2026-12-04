<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_its_operational_sections_and_controls(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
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
        $this->get(route('vendor.dashboard'))
            ->assertOk()
            ->assertSeeText('Vendor dashboard')
            ->assertSeeText('Needs attention')
            ->assertSeeText('Orders to fulfil')
            ->assertSee('mobileOrderSearch', false)
            ->assertSee('sidebarToggleButton', false);
    }
}
