<?php

namespace Tests\Feature;

use App\Filament\Resources\BannerResource\Pages\CreateBanner;
use App\Filament\Resources\BannerResource\Pages\EditBanner;
use App\Filament\Resources\BannerResource\Pages\ListBanners;
use App\Models\Banner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PopupBannerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        config(['app.admin_emails' => []]);
        $this->actingAs(User::factory()->create());
    }

    private function banner(array $attributes = []): Banner
    {
        return Banner::create($attributes + ['image' => 'banners/eid.webp', 'is_active' => true]);
    }

    public function test_enabled_banner_shows_on_home_page_only(): void
    {
        $this->banner();

        $this->get('/')->assertOk()->assertSee('id="popup-banner"', false)->assertSee('storage/banners/eid.webp', false)->assertSee('popup.js', false);
        $this->get('/about')->assertOk()->assertDontSee('popup-banner', false);
    }

    public function test_nothing_is_added_when_no_banner_is_enabled(): void
    {
        $this->banner(['is_active' => false]);

        $this->get('/')->assertOk()->assertDontSee('popup-banner', false)->assertDontSee('popup.js', false);
    }

    public function test_home_page_works_before_the_migration_has_run(): void
    {
        Schema::drop('banners');

        $this->get('/')->assertOk()->assertDontSee('popup-banner', false);
    }

    public function test_admin_pages_load(): void
    {
        $banner = $this->banner();

        foreach (['', '/create', "/{$banner->id}/edit"] as $path) {
            $this->get('/admin/banners' . $path)->assertOk();
        }
    }

    public function test_admin_can_upload_a_banner(): void
    {
        Livewire::test(CreateBanner::class)
            ->fillForm(['image' => UploadedFile::fake()->image('b.jpg', 2000, 2000), 'is_active' => true])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect('/admin/banners');

        $banner = Banner::firstOrFail();
        $this->assertTrue($banner->is_active);
        Storage::disk('public')->assertExists($banner->image);
        $this->assertSame(1600, getimagesizefromstring(Storage::disk('public')->get($banner->image))[0]);
    }

    public function test_saving_an_edit_returns_to_the_list(): void
    {
        Storage::disk('public')->put('banners/eid.webp', 'x');
        $banner = $this->banner();

        Livewire::test(EditBanner::class, ['record' => $banner->getRouteKey()])
            ->fillForm(['is_active' => false])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertRedirect('/admin/banners');

        $this->assertFalse($banner->fresh()->is_active);
    }

    public function test_tiny_image_is_rejected(): void
    {
        Livewire::test(CreateBanner::class)
            ->fillForm(['image' => UploadedFile::fake()->image('b.jpg', 300, 200)])
            ->call('create')
            ->assertHasFormErrors(['image']);

        $this->assertSame(0, Banner::count());
    }

    public function test_switching_one_on_in_the_list_switches_the_others_off(): void
    {
        $old = $this->banner();
        $new = $this->banner(['is_active' => false]);

        $list = Livewire::test(ListBanners::class)->call('updateTableColumnState', 'is_active', (string) $new->id, true);
        $this->assertTrue($new->fresh()->is_active);
        $this->assertFalse($old->fresh()->is_active);

        $list->call('updateTableColumnState', 'is_active', (string) $new->id, false);
        $this->assertNull(Banner::current());
    }

    public function test_replaced_and_deleted_images_are_removed(): void
    {
        Storage::disk('public')->put('banners/a.webp', 'a');
        Storage::disk('public')->put('banners/b.webp', 'b');
        $banner = $this->banner(['image' => 'banners/a.webp']);

        $banner->update(['image' => 'banners/b.webp']);
        Storage::disk('public')->assertMissing('banners/a.webp');
        Storage::disk('public')->assertExists('banners/b.webp');

        $banner->delete();
        Storage::disk('public')->assertMissing('banners/b.webp');
    }
}
