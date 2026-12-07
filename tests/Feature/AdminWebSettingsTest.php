<?php

namespace Tests\Feature;

use App\Models\HomeBanner;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWebSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_customer_home_banners_and_promotions(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin, 'admin');

        $this->get(route('admin.web-settings.banners.index'))
            ->assertOk()
            ->assertSeeText('Web settings')
            ->assertSeeText('Home banners')
            ->assertSeeText('Offers & promotions');

        $this->post(route('admin.web-settings.banners.store'), [
            'title' => 'Fresh homepage headline',
            'image' => UploadedFile::fake()->image('home-banner.png'),
            'link_url' => '/products',
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.web-settings.banners.index'));

        $banner = HomeBanner::where('title', 'Fresh homepage headline')->firstOrFail();
        $bannerImagePath = $banner->image_path;
        Storage::disk('public')->assertExists($bannerImagePath);
        $this->assertSame(1, $banner->sort_order);
        $this->assertSame(2, HomeBanner::where('title', 'Discover The Future Of Electronics!')->value('sort_order'));
        $this->get(route('home'))
            ->assertSee('<a href="/products" class="hero-banner-link" aria-label="Fresh homepage headline">', false)
            ->assertDontSeeText('Fresh homepage headline')
            ->assertDontSee('hero-overlay', false)
            ->assertDontSee('hero-btn', false);

        $this->put(route('admin.web-settings.banners.update', $banner), [
            'title' => 'Updated homepage headline',
            'link_url' => '/products',
            'sort_order' => 0,
        ])->assertRedirect(route('admin.web-settings.banners.index'));

        $this->assertFalse($banner->fresh()->is_active);
        $this->assertSame(4, $banner->fresh()->sort_order);
        $this->get(route('home'))
            ->assertDontSeeText('Updated homepage headline')
            ->assertSee('aria-label="Discover The Future Of Electronics!"', false);

        $this->delete(route('admin.web-settings.banners.destroy', $banner))
            ->assertRedirect(route('admin.web-settings.banners.index'));
        Storage::disk('public')->assertMissing($bannerImagePath);
        $this->assertSame([1, 2, 3], HomeBanner::orderBy('sort_order')->pluck('sort_order')->all());

        $this->post(route('admin.web-settings.promotions.store'), [
            'placement' => 'tile',
            'title' => 'Spring promotion tile',
            'image' => UploadedFile::fake()->image('promotion.png'),
            'link_url' => '/products',
            'sort_order' => 3,
            'is_active' => 1,
        ])->assertRedirect(route('admin.web-settings.promotions.index'));

        $promotion = Promotion::where('title', 'Spring promotion tile')->firstOrFail();
        $oldPromotionImagePath = $promotion->image_path;
        Storage::disk('public')->assertExists($oldPromotionImagePath);
        $this->get(route('home'))->assertSee('alt="Spring promotion tile"', false);

        $this->put(route('admin.web-settings.promotions.update', $promotion), [
            'placement' => 'callout',
            'label' => 'SPRING OFFER',
            'title' => 'Spring savings',
            'description' => 'Save on selected products.',
            'image' => UploadedFile::fake()->image('updated-promotion.png'),
            'button_text' => 'Explore offers',
            'link_url' => '/products',
            'discount_percentage' => 25,
            'supporting_text' => 'Limited time only',
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect(route('admin.web-settings.promotions.index'));

        $promotion->refresh();
        Storage::disk('public')->assertMissing($oldPromotionImagePath);
        $this->get(route('home'))
            ->assertSeeText('Spring savings')
            ->assertSeeText('SPRING OFFER')
            ->assertSeeText('25%');

        $updatedPromotionImagePath = $promotion->image_path;
        $this->delete(route('admin.web-settings.promotions.destroy', $promotion))
            ->assertRedirect(route('admin.web-settings.promotions.index'));
        Storage::disk('public')->assertMissing($updatedPromotionImagePath);
    }

    public function test_web_settings_are_only_available_to_admins(): void
    {
        $this->get(route('admin.web-settings.banners.index'))
            ->assertRedirect(route('admin.login'));

        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user, 'admin')
            ->get(route('admin.web-settings.promotions.index'))
            ->assertForbidden();
    }
}
