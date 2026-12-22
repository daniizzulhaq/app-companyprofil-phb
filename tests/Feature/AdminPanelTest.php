<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\Message;
use App\Models\Portfolio;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed();
        $this->admin = User::where('email', 'admin@pasukanhb.co.id')->firstOrFail();
    }

    public function test_every_admin_page_renders(): void
    {
        $this->actingAs($this->admin);

        $pages = [
            'admin.dashboard', 'admin.settings.edit', 'admin.appearance.edit', 'admin.about.edit',
            'admin.services.index', 'admin.services.create', 'admin.pricing-plans.index', 'admin.pricing-plans.create',
            'admin.portfolios.index', 'admin.portfolios.create', 'admin.advantages.index', 'admin.advantages.create',
            'admin.work-steps.index', 'admin.work-steps.create', 'admin.testimonials.index', 'admin.testimonials.create',
            'admin.faqs.index', 'admin.faqs.create', 'admin.posts.index', 'admin.posts.create',
            'admin.messages.index', 'admin.account.edit',
        ];

        foreach ($pages as $page) {
            $this->get(route($page))->assertOk();
        }

        $this->get(route('admin.services.edit', Service::first()))->assertOk();
        $this->get(route('admin.portfolios.edit', Portfolio::first()))->assertOk();
        $this->get(route('admin.posts.edit', Post::first()))->assertOk();
        $this->get(route('admin.services.index', ['q' => 'Web']))->assertOk()->assertSee('Web Development');
    }

    public function test_service_crud_with_feature_lines(): void
    {
        $this->actingAs($this->admin)->post(route('admin.services.store'), [
            'category' => 'software', 'icon' => 'cloud',
            'title_id' => 'Cloud Hosting', 'title_en' => '', 'title_zh' => '',
            'description_id' => 'Hosting cepat',
            'features_id' => "Fitur A\nFitur B\n\n",
            'sort_order' => 10, 'is_active' => '1',
        ])->assertRedirect(route('admin.services.index'))->assertSessionHas('success');

        $service = Service::where('title_id', 'Cloud Hosting')->firstOrFail();
        $this->assertSame(['Fitur A', 'Fitur B'], $service->features_id);

        $this->put(route('admin.services.update', $service), [...$service->only(['category', 'icon', 'title_id', 'sort_order']), 'is_active' => '0'])
            ->assertSessionHasNoErrors();
        $this->assertFalse($service->fresh()->is_active);

        $this->delete(route('admin.services.destroy', $service))->assertSessionHas('success');
        $this->assertModelMissing($service);
    }

    public function test_service_requires_indonesian_title(): void
    {
        $this->actingAs($this->admin)->post(route('admin.services.store'), [
            'category' => 'ai', 'icon' => 'bolt', 'title_en' => 'Only English', 'sort_order' => 1,
        ])->assertSessionHasErrors('title_id');
    }

    public function test_portfolio_upload_is_converted_to_webp(): void
    {
        $this->actingAs($this->admin)->post(route('admin.portfolios.store'), [
            'title_id' => 'Proyek Baru Keren', 'category' => 'web', 'technologies' => 'Laravel, Vue, ',
            'sort_order' => 1, 'is_active' => '1',
            'image' => UploadedFile::fake()->image('main.jpg', 2400, 1600),
            'gallery' => [UploadedFile::fake()->image('g1.png', 800, 600)],
        ])->assertSessionHasNoErrors();

        $portfolio = Portfolio::where('slug', 'proyek-baru-keren')->firstOrFail();
        $this->assertStringEndsWith('.webp', $portfolio->image);
        Storage::disk('public')->assertExists($portfolio->image);
        $this->assertSame(['Laravel', 'Vue'], $portfolio->technologies);
        $this->assertCount(1, $portfolio->images);

        [$width] = getimagesizefromstring(Storage::disk('public')->get($portfolio->image));
        $this->assertSame(1600, $width);
    }

    public function test_upload_rejects_non_images(): void
    {
        $this->actingAs($this->admin)->post(route('admin.portfolios.store'), [
            'title_id' => 'X', 'category' => 'web', 'sort_order' => 1,
            'image' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('image');
    }

    public function test_appearance_updates_settings_and_flushes_cache(): void
    {
        $sections = collect(home_sections())->reverse()->values()->map(fn ($s) => [...$s, 'visible' => $s['key'] !== 'faq'])->all();

        $this->actingAs($this->admin)->put(route('admin.appearance.update'), [
            'color_primary' => '#ff0000', 'color_secondary' => '#112233',
            'font_heading' => 'Poppins', 'font_body' => 'Inter',
            'hero_title_id' => 'Judul *baru*',
            'hero_stats' => [['value' => '99+', 'label_id' => 'Klien'], ['value' => '']],
            'home_sections' => json_encode($sections),
        ])->assertSessionHasNoErrors();

        $this->assertSame('#FF0000', setting('color_primary'));
        $this->assertCount(1, setting_json('hero_stats'));
        $this->assertSame('contact', home_sections()[0]['key']);

        $this->get('/')->assertSee('--c-primary: 255 0 0', false)->assertSee('Poppins')->assertSee('<span class="text-primary">baru</span>', false)->assertDontSee('id="faq"', false);
    }

    public function test_appearance_rejects_invalid_font_and_color(): void
    {
        $this->actingAs($this->admin)->put(route('admin.appearance.update'), [
            'color_primary' => 'red;}body{display:none', 'color_secondary' => '#112233',
            'font_heading' => "Evil'Font", 'font_body' => 'Inter', 'hero_title_id' => 'x', 'home_sections' => '[]',
        ])->assertSessionHasErrors(['color_primary', 'font_heading']);
    }

    public function test_general_settings_extract_maps_src_and_normalize_whatsapp(): void
    {
        $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'company_name' => 'PASUKAN HUDANG BERANG',
            'whatsapp' => '0812-9999-8888',
            'maps_embed' => '<iframe src="https://www.google.com/maps/embed?pb=abc" width="600"></iframe>',
        ])->assertSessionHasNoErrors();

        $this->assertSame('6281299998888', setting('whatsapp'));
        $this->assertSame('https://www.google.com/maps/embed?pb=abc', setting('maps_embed'));

        $this->put(route('admin.settings.update'), ['company_name' => 'X', 'maps_embed' => 'javascript:alert(1)'])
            ->assertSessionHasErrors('maps_embed');
    }

    public function test_contact_socials_can_be_managed_and_appear_in_footer(): void
    {
        $this->actingAs($this->admin)->get(route('admin.settings.edit'))->assertOk()->assertSee('name="social_telegram"', false);

        $this->put(route('admin.settings.update'), [
            'company_name' => 'PASUKAN HUDANG BERANG',
            'whatsapp' => '081299998888',
            'social_instagram' => 'https://instagram.com/contoh',
            'social_telegram' => 'https://t.me/contoh',
            'social_x' => '',
        ])->assertSessionHasNoErrors();

        $this->get('/')->assertOk()
            ->assertSee('href="https://wa.me/6281299998888"', false)
            ->assertSee('href="https://instagram.com/contoh"', false)
            ->assertSee('href="https://t.me/contoh"', false)
            ->assertDontSee('X (Twitter)');
    }

    public function test_post_publish_sets_date_and_slug(): void
    {
        $this->actingAs($this->admin)->post(route('admin.posts.store'), [
            'title_id' => 'Artikel Baru Hari Ini', 'content_id' => '<p>Isi</p>', 'status' => 'published',
        ])->assertSessionHasNoErrors();

        $post = Post::where('slug', 'artikel-baru-hari-ini')->firstOrFail();
        $this->assertNotNull($post->published_at);
        $this->get('/blog/artikel-baru-hari-ini')->assertOk();
    }

    public function test_messages_flow(): void
    {
        $message = Message::whereNull('read_at')->firstOrFail();

        $this->actingAs($this->admin)->get(route('admin.messages.show', $message))->assertOk()->assertSee($message->email);
        $this->assertNotNull($message->fresh()->read_at);

        $this->patch(route('admin.messages.toggle-read', $message))->assertSessionHas('success');
        $this->assertNull($message->fresh()->read_at);

        $this->delete(route('admin.messages.destroy', $message))->assertRedirect(route('admin.messages.index'));
        $this->assertModelMissing($message);
    }

    public function test_faq_crud(): void
    {
        $this->actingAs($this->admin)->post(route('admin.faqs.store'), [
            'question_id' => 'Apakah bisa?', 'answer_id' => 'Bisa.', 'sort_order' => 9,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('faqs', ['question_id' => 'Apakah bisa?', 'is_active' => false]);
        $this->assertSame(7, Faq::count());
    }

    public function test_password_change(): void
    {
        $this->actingAs($this->admin)->put(route('admin.account.password'), [
            'current_password' => 'password', 'password' => 'RahasiaBaru123', 'password_confirmation' => 'RahasiaBaru123',
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->put(route('admin.account.password'), [
            'current_password' => 'salah', 'password' => 'abc', 'password_confirmation' => 'abc',
        ])->assertSessionHasErrorsIn('updatePassword', ['current_password', 'password']);
    }

    public function test_settings_are_cached(): void
    {
        setting('company_name');
        Setting::query()->update(['value' => 'changed directly']);

        $this->assertSame('PASUKAN HUDANG BERANG', setting('company_name'));
    }
}
