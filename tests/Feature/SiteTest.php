<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\News;
use App\Models\Service;
use Database\Seeders\CompanyProfileSeeder;
use App\Models\Subscribe;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    public static function publicPages(): array
    {
        return array_map(fn ($u) => [$u], [
            '/', '/about', '/services', '/contact', '/teams', '/gallery',
            '/blogs', '/career', '/library', '/terms-and-conditions', '/privacy-policy',
        ]);
    }

    /** @dataProvider publicPages */
    public function test_public_pages_load(string $url): void
    {
        $this->get($url)->assertOk();
    }

    public function test_seed_route_is_gone(): void
    {
        $this->get('/seed')->assertNotFound();
    }

    public function test_contact_form_stores_message(): void
    {
        $this->post('/send', [
            'name' => 'Jane', 'phone' => '0123', 'address' => 'Dhaka',
            'service' => 'Audit', 'message' => 'Hello',
        ])->assertRedirect();

        $this->assertSame(1, Message::count());
    }

    public function test_contact_form_validates(): void
    {
        $this->post('/send', ['name' => 'Jane'])->assertSessionHasErrors(['phone', 'address', 'service', 'message']);
        $this->assertSame(0, Message::count());
    }

    public function test_subscribe_rejects_duplicates(): void
    {
        $this->post('/subscribe', ['email' => 'a@example.com'])->assertSessionHasNoErrors();
        $this->post('/subscribe', ['email' => 'a@example.com'])->assertSessionHasErrors('email');

        $this->assertSame(1, Subscribe::count());
    }

    public function test_updating_news_without_new_image_keeps_the_file(): void
    {
        Storage::fake('public');
        $path = UploadedFile::fake()->image('post.jpg')->store('', 'public');

        $news = News::create(['title' => 'T', 'category' => 'business', 'image' => $path, 'description' => '<p>x</p>']);
        $news->update(['title' => 'New title']);

        Storage::disk('public')->assertExists($path);
    }

    public function test_replacing_news_image_deletes_old_file(): void
    {
        Storage::fake('public');
        $old = UploadedFile::fake()->image('old.jpg')->store('', 'public');
        $new = UploadedFile::fake()->image('new.jpg')->store('', 'public');

        $news = News::create(['title' => 'T', 'category' => 'business', 'image' => $old, 'description' => '<p>x</p>']);
        $news->update(['image' => $new]);

        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($new);
    }

    public function test_blog_body_is_sanitized(): void
    {
        $news = News::create([
            'title' => 'T', 'category' => 'business', 'image' => 'x.jpg',
            'description' => '<p>ok</p><script>alert(1)</script>',
        ]);

        $this->get(route('blogs.show', $news))->assertOk()->assertSee('<p>ok</p>', false)->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_profile_seeder_creates_ten_services_and_is_repeatable(): void
    {
        Storage::fake('public');

        $this->seed(CompanyProfileSeeder::class);
        $this->seed(CompanyProfileSeeder::class);

        $this->assertSame(10, Service::count());
        $this->assertSame('Accounting & Bookkeeping', Service::ordered()->first()->title);
    }

    public function test_service_detail_page_shows_all_features(): void
    {
        Storage::fake('public');
        $this->seed(CompanyProfileSeeder::class);
        $service = Service::where('slug', 'tax-consultancy')->firstOrFail();

        $response = $this->get('/services/tax-consultancy')->assertOk()
            ->assertSee('Tax Consultancy')
            ->assertSee('Navigate taxation with confidence.')
            ->assertSee('Our approach: Compliant • Strategic • Practical');

        foreach ($service->features_list as $feature) {
            $response->assertSee($feature);
        }
    }

    public function test_service_cards_link_to_detail_pages(): void
    {
        Storage::fake('public');
        $this->seed(CompanyProfileSeeder::class);

        $this->get('/services')->assertOk()
            ->assertSee(route('services.show', 'vat-consultancy'), false)
            ->assertSee('+7 more'); // VAT has 10 items, card previews 3

        $this->get('/')->assertOk()->assertSee(route('services.show', 'audit-assurance'), false);
    }

    public function test_unknown_service_returns_404(): void
    {
        $this->get('/services/does-not-exist')->assertNotFound();
    }

    public function test_new_service_gets_a_slug_automatically(): void
    {
        $a = Service::create(['title' => 'Payroll Help', 'features' => 'One']);
        $b = Service::create(['title' => 'Payroll Help', 'features' => 'Two']);

        $this->assertSame('payroll-help', $a->slug);
        $this->assertSame('payroll-help-2', $b->slug);
    }

    public function test_footer_links_to_legal_pages(): void
    {
        $this->get('/')
            ->assertSee(route('terms'), false)
            ->assertSee(route('privacy'), false);

        $this->get('/privacy-policy')->assertSee('Professional confidentiality')->assertSee(config('company.email'));
        $this->get('/terms-and-conditions')->assertSee('Governing law')->assertSee('courts of Dhaka');
    }

    private function makePost(array $attributes = []): News
    {
        return News::create($attributes + [
            'title' => 'Five VAT changes in this budget',
            'category' => 'business',
            'image' => 'news/cover.webp',
            'description' => '<p>What changes for your business &amp; how to prepare.</p>',
        ]);
    }

    public function test_blog_posts_get_readable_addresses_and_old_links_redirect(): void
    {
        $news = $this->makePost();
        $this->assertSame('five-vat-changes-in-this-budget', $news->slug);

        $this->get('/blogs/five-vat-changes-in-this-budget')->assertOk()->assertSee('Five VAT changes in this budget');
        $this->get('/blogs/' . $news->id)->assertRedirect('/blogs/five-vat-changes-in-this-budget')->assertStatus(301);
        $this->get('/blogs/no-such-post')->assertNotFound();
    }

    public function test_blog_post_has_article_data_and_share_tags(): void
    {
        $news = $this->makePost();

        $this->get(route('blogs.show', $news))
            ->assertOk()
            ->assertSee('"@type":"Article"', false)
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('storage/news/cover.webp', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('lang="en"', false);
    }

    public function test_bangla_post_is_tagged_as_bangla(): void
    {
        $news = $this->makePost(['title' => 'ফিনটেক ও ই-কমার্স ইকোসিস্টেম', 'description' => '<p>বাংলাদেশের নতুন বাণিজ্যবিপ্লব</p>']);

        $this->assertNotSame('', $news->slug);
        $this->get(route('blogs.show', $news))
            ->assertOk()
            ->assertSee('lang="bn"', false)
            ->assertSee('<meta property="og:locale" content="bn_BD">', false);
    }

    public function test_home_page_has_business_data_and_share_tags(): void
    {
        $this->seed(CompanyProfileSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('"ProfessionalService"', false)
            ->assertSee('<link rel="canonical" href="' . url('/') . '">', false)
            ->assertSee('og-default.jpg', false)
            ->assertSee('twitter:card', false);
    }

    public function test_sitemap_lists_pages_services_and_posts(): void
    {
        $this->seed(CompanyProfileSeeder::class);
        $news = $this->makePost();

        $response = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);
        $locs = array_map('strval', $xml->xpath('//*[local-name()="loc"]'));
        $this->assertContains(route('contact'), $locs);
        $this->assertContains(route('services.show', Service::firstOrFail()), $locs);
        $this->assertContains(route('blogs.show', $news), $locs);
    }

    public function test_new_post_appears_in_cached_sitemap(): void
    {
        $this->get('/sitemap.xml')->assertOk();
        $news = $this->makePost(['title' => 'Brand new post']);

        $this->get('/sitemap.xml')->assertSee(route('blogs.show', $news), false);
    }

    public function test_robots_points_to_sitemap_and_hides_admin(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: ' . route('sitemap'));
    }

    public function test_blog_list_is_paginated(): void
    {
        foreach (range(1, 11) as $i) {
            $this->makePost(['title' => "Post number $i"]);
        }

        $this->get('/blogs')->assertOk()->assertSee('Post number 11')->assertDontSee('Post number 2<')->assertSee('class="pager"', false);
        $this->get('/blogs?page=2')->assertOk()->assertSee('Post number 2')
            ->assertSee('<link rel="canonical" href="' . url('/blogs') . '?page=2">', false);
    }

    public function test_ceo_direct_email_is_shown_and_personal_gmail_is_not(): void
    {
        $this->get('/contact')->assertOk()
            ->assertSee('mailto:' . config('company.email'), false)
            ->assertSee('mailto:mozammel@mhbcon.com', false);
        $this->get('/about')->assertOk()->assertSee('mozammel@mhbcon.com');

        foreach (['/', '/about', '/contact', '/privacy-policy'] as $url) {
            $this->get($url)->assertDontSee('gmail');
        }
    }

    public function test_header_has_whatsapp_button_that_can_be_switched_off(): void
    {
        $this->get('/')->assertOk()->assertSee('https://wa.me/' . config('company.whatsapp') . '?text=Hello%20MHBCon', false);

        config(['company.whatsapp' => '']);
        $this->get('/')->assertOk()->assertDontSee('wa.me', false);
    }
}
