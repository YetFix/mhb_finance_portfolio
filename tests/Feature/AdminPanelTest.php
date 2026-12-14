<?php

namespace Tests\Feature;

use App\Filament\Resources\MessageResource\Pages\ViewMessage;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Models\Career;
use App\Models\Message;
use App\Models\News;
use App\Models\User;
use Database\Seeders\CompanyProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.admin_emails' => []]);
        $this->seed(CompanyProfileSeeder::class);
        $this->admin = User::factory()->create();

        Message::create(['name' => 'Rahim', 'phone' => '+8801700000000', 'address' => 'Dhaka', 'service' => 'Tax Consultancy', 'message' => 'Need help with returns']);
        News::create(['title' => 'VAT update', 'category' => 'vat', 'image' => 'news/x.jpg', 'description' => '<p>Body</p>']);
        Career::create(['title' => 'Accountant', 'deadline' => now()->addWeek(), 'circular' => 'careers/x.pdf']);
    }

    public static function adminPages(): array
    {
        return array_map(fn ($u) => [$u], [
            '/admin', '/admin/messages', '/admin/subscribes', '/admin/subscribes/create',
            '/admin/services', '/admin/services/create', '/admin/services/tax-consultancy/edit',
            '/admin/news', '/admin/news/create', '/admin/galleries', '/admin/galleries/create',
            '/admin/teams', '/admin/teams/create', '/admin/libraries', '/admin/libraries/create',
            '/admin/careers', '/admin/careers/create', '/admin/offices',
            '/admin/offices/create', '/admin/users', '/admin/users/create',
        ]);
    }

    /** @dataProvider adminPages */
    public function test_admin_pages_load(string $url): void
    {
        $this->actingAs($this->admin)->get($url)->assertOk();
    }

    public function test_single_record_sections_open_the_edit_form(): void
    {
        $this->actingAs($this->admin)->get('/admin/abouts')->assertRedirect('/admin/abouts/1/edit');
        $this->actingAs($this->admin)->get('/admin/abouts/1/edit')->assertOk();
        $this->actingAs($this->admin)->get('/admin/contacts')->assertRedirect('/admin/contacts/1/edit');
        $this->actingAs($this->admin)->get('/admin/contacts/1/edit')->assertOk();
    }

    public function test_login_page_is_branded(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('css/admin.css', false)->assertSee('MHBCon');
    }

    public function test_enquiry_can_be_viewed_and_status_changed(): void
    {
        $message = Message::first();

        $this->actingAs($this->admin)->get("/admin/messages/{$message->id}")
            ->assertOk()->assertSee('Need help with returns')->assertSee('Tax Consultancy');

        Livewire::actingAs($this->admin)
            ->test(ViewMessage::class, ['record' => $message->getRouteKey()])
            ->callAction('mark_onboarded');

        $this->assertSame('onboarded', $message->fresh()->status);
    }

    public function test_enquiries_cannot_be_created_in_admin(): void
    {
        $this->actingAs($this->admin)->get('/admin/messages/create')->assertNotFound();
    }

    public function test_editing_a_user_without_password_keeps_it(): void
    {
        $other = User::factory()->create(['password' => 'secret-pass-1']);

        Livewire::actingAs($this->admin)
            ->test(EditUser::class, ['record' => $other->getRouteKey()])
            ->fillForm(['name' => 'Renamed', 'password' => ''])
            ->call('save')
            ->assertHasNoFormErrors();

        $other->refresh();
        $this->assertSame('Renamed', $other->name);
        $this->assertTrue(Hash::check('secret-pass-1', $other->password));
    }
}
