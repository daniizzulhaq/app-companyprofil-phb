<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\Portfolio;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
    }

    public function test_home_page_renders_all_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('PASUKAN HUDANG BERANG')
            ->assertSee('id="services"', false)
            ->assertSee('id="pricing"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('wa.me/6281234567890', false);
    }

    public function test_language_switch_via_query_and_route(): void
    {
        $this->get('/?lang=en')->assertOk()->assertSee('Free Consultation')->assertSee('lang="en"', false);
        $this->get('/')->assertSee('Free Consultation'); // tersimpan di session

        $this->from('/')->get('/lang/zh')->assertRedirect('/');
        $this->get('/')->assertSee('免费咨询')->assertSee('lang="zh-CN"', false);

        $this->get('/lang/xx')->assertNotFound();
    }

    public function test_translation_falls_back_to_indonesian(): void
    {
        $portfolio = Portfolio::first();
        $portfolio->update(['title_en' => null]);

        $this->get('/portofolio/'.$portfolio->slug.'?lang=en')->assertOk()->assertSee($portfolio->title_id);
    }

    public function test_hidden_section_is_not_rendered(): void
    {
        Setting::setMany(['home_sections' => collect(home_sections())->map(fn ($s) => [...$s, 'visible' => $s['key'] !== 'pricing'])->all()]);

        $this->get('/')->assertOk()->assertDontSee('id="pricing"', false);
    }

    public function test_portfolio_and_blog_pages(): void
    {
        $portfolio = Portfolio::first();
        $post = Post::first();

        $this->get('/portofolio/'.$portfolio->slug)->assertOk()->assertSee($portfolio->title_id);
        $this->get('/blog')->assertOk()->assertSee($post->title_id);
        $this->get('/blog/'.$post->slug)->assertOk()->assertSee('BlogPosting');

        $post->update(['status' => Post::STATUS_DRAFT]);
        $this->get('/blog/'.$post->slug)->assertNotFound();
        $this->get('/portofolio/tidak-ada')->assertNotFound();
    }

    public function test_sitemap_and_robots(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->assertSee('/portofolio/', false);
        $this->get('/robots.txt')->assertOk()->assertSee('User-agent');
    }

    public function test_contact_form_saves_message(): void
    {
        $this->post('/kontak', $this->contactPayload())
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact_success');

        $this->assertDatabaseHas('messages', ['email' => 'budi@example.com', 'read_at' => null]);
    }

    public function test_contact_form_validates_input(): void
    {
        $this->post('/kontak', $this->contactPayload(['email' => 'bukan-email', 'message' => 'x']))
            ->assertSessionHasErrors(['email', 'message']);
    }

    public function test_contact_honeypot_and_fast_submissions_are_ignored(): void
    {
        $before = Message::count();

        $this->post('/kontak', $this->contactPayload(['website' => 'http://spam.test']))->assertSessionHas('contact_success');
        $this->post('/kontak', $this->contactPayload(['_ts' => Crypt::encryptString((string) now()->timestamp)]))->assertSessionHas('contact_success');

        $this->assertSame($before, Message::count());
    }

    public function test_contact_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/kontak', $this->contactPayload());
        }

        $this->post('/kontak', $this->contactPayload())->assertSessionHasErrors('throttle');
    }

    public function test_media_fallback_route(): void
    {
        $path = Portfolio::first()->image;

        $this->get('/media/'.$path)->assertOk();
        $this->get('/media/../.env')->assertNotFound();
    }

    private function contactPayload(array $overrides = []): array
    {
        return [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'phone' => '0812 3456 7890',
            'subject' => 'Tanya harga',
            'message' => 'Halo, saya ingin konsultasi pembuatan website.',
            'website' => '',
            '_ts' => Crypt::encryptString((string) now()->subMinute()->timestamp),
            ...$overrides,
        ];
    }
}
