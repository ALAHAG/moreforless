<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\Setting;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\Concerns\SiteIsLive;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase, SiteIsLive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
        $this->siteIsLive();
    }

    public function test_home_page_renders_content_from_the_database(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Something for Everyone')
            ->assertSee('Why More For Less?')
            ->assertSee('About More For Less')
            ->assertSee('For Her')
            ->assertSee('ClothingStore', escape: false);
    }

    public function test_category_pages_render(): void
    {
        foreach (['women', 'men', 'kids'] as $slug) {
            $this->get("/$slug")->assertOk();
        }
    }

    public function test_unknown_slug_returns_404(): void
    {
        $this->get('/does-not-exist')->assertNotFound();
    }

    public function test_category_page_lists_only_published_products(): void
    {
        $category = Category::where('slug', 'women')->first();

        Product::create([
            'category_id' => $category->id,
            'name' => 'Visible Jumper',
            'slug' => 'visible-jumper',
            'price' => 29.99,
            'is_published' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Hidden Jumper',
            'slug' => 'hidden-jumper',
            'price' => 19.99,
            'is_published' => false,
        ]);

        $this->get('/women')
            ->assertOk()
            ->assertSee('Visible Jumper')
            ->assertSee('$29.99')
            ->assertDontSee('Hidden Jumper');
    }

    public function test_category_page_shows_empty_state_with_no_products(): void
    {
        $this->get('/men')
            ->assertOk()
            ->assertSee('Nothing here just yet');
    }

    public function test_product_without_price_hides_the_price(): void
    {
        $category = Category::where('slug', 'kids')->first();

        Product::create([
            'category_id' => $category->id,
            'name' => 'Priceless Tee',
            'slug' => 'priceless-tee',
            'price' => null,
            'is_published' => true,
        ]);

        $this->get('/kids')
            ->assertOk()
            ->assertSee('Priceless Tee')
            ->assertDontSee('$0.00');
    }

    public function test_hero_falls_back_to_headline_block_when_no_slides_exist(): void
    {
        // SiteContentSeeder ships the real banner; clear it to exercise the
        // no-slides branch.
        HeroSlide::query()->delete();

        $this->get('/')
            ->assertOk()
            ->assertSee(Setting::get('hero.strip'))
            ->assertDontSee('aria-roledescription="carousel"', escape: false);
    }

    public function test_desktop_slider_renders_when_a_slide_exists(): void
    {
        HeroSlide::create([
            'image_path' => 'slides/banner.jpg',
            'alt' => 'Banner',
            'headline' => 'Big Sale',
            'is_published' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('aria-roledescription="carousel"', escape: false)
            ->assertSee('Big Sale')
            // No mobile image on any slide, so the fallback block is still present.
            ->assertSee(Setting::get('hero.strip'));
    }

    public function test_unpublished_slides_are_not_rendered(): void
    {
        HeroSlide::create([
            'image_path' => 'slides/hidden.jpg',
            'alt' => 'Hidden',
            'headline' => 'Should Not Appear',
            'is_published' => false,
        ]);

        $this->get('/')->assertOk()->assertDontSee('Should Not Appear');
    }

    public function test_contact_form_stores_and_mails_the_message(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Jamie Smith',
            'email' => 'jamie@example.com',
            'message' => 'Do you stock size 14 in the ribbed jumper?',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Jamie Smith',
            'email' => 'jamie@example.com',
        ]);

        Mail::assertSent(\App\Mail\ContactMessageReceived::class);
    }

    public function test_contact_form_rejects_a_filled_honeypot(): void
    {
        $this->post('/contact', [
            'name' => 'Spam Bot',
            'email' => 'spam@example.com',
            'message' => 'Buy cheap things right now please',
            'website' => 'http://spam.example',
        ])->assertSessionHasErrors('website');

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $this->post('/contact', [])
            ->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_settings_with_dotted_keys_resolve(): void
    {
        // Regression: data_get() treated 'contact.email' as nested traversal.
        $this->assertSame('moreforless.au@gmail.com', setting('contact.email'));
        $this->assertIsArray(setting('values.cards'));
        $this->assertCount(4, setting('values.cards'));
        $this->assertNull(setting('does.not.exist'));
        $this->assertSame('fallback', setting('does.not.exist', 'fallback'));
    }

    public function test_saving_a_setting_busts_the_cache(): void
    {
        $this->assertSame('More For Less', setting('site.name'));

        Setting::put('site.name', 'Changed Name');

        $this->assertSame('Changed Name', setting('site.name'));
    }
}
