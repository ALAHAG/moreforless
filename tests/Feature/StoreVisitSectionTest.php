<?php

namespace Tests\Feature;

use App\Models\Setting;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SiteIsLive;
use Tests\TestCase;

class StoreVisitSectionTest extends TestCase
{
    use RefreshDatabase, SiteIsLive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
        $this->siteIsLive();
    }

    public function test_the_band_renders_with_the_store_address(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Visit us in store')
            ->assertSee('More Value. Less Spend.')
            ->assertSee('Laverton Market, Shed 2/14 Leakes Rd, Laverton North VIC 3026')
            ->assertSee('Get directions');
    }

    public function test_it_sits_directly_below_the_hero_and_above_the_categories(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $hero = strpos($html, 'id="home"');
        $visit = strpos($html, 'id="visit"');
        $categories = strpos($html, 'id="categories"');

        $this->assertNotFalse($visit, 'The visit band is missing.');
        $this->assertTrue($hero < $visit, 'The band should come after the hero.');
        $this->assertTrue($visit < $categories, 'The band should come before the categories.');
    }

    public function test_it_links_to_the_map(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(Setting::get('contact.map_url'), escape: false);
    }

    public function test_it_can_be_switched_off(): void
    {
        Setting::put('store.enabled', false);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('id="visit"', $html);
    }

    public function test_every_string_is_editable(): void
    {
        Setting::putMany([
            'store.eyebrow' => 'Come and see us',
            'store.heading' => 'Best prices at the stall',
            'store.body' => 'Fresh stock every weekend.',
            'store.cta_label' => 'Find the stall',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Come and see us')
            ->assertSee('Best prices at the stall')
            ->assertSee('Fresh stock every weekend.')
            ->assertSee('Find the stall');
    }

    public function test_opening_hours_are_hidden_until_set(): void
    {
        // Seeded blank deliberately — a made-up default would be wrong information.
        $this->get('/')->assertOk()->assertDontSee('lucide-clock', escape: false);

        Setting::put('store.hours', 'Saturdays & Sundays, 7am – 2pm');

        $this->get('/')->assertOk()->assertSee('Saturdays & Sundays, 7am – 2pm');
    }

    public function test_the_address_is_not_duplicated_into_its_own_setting(): void
    {
        // The band reuses contact.location so the address exists in one place.
        Setting::put('contact.location', 'A New Address, Somewhere VIC 3000');

        $this->get('/')->assertOk()->assertSee('A New Address, Somewhere VIC 3000');
    }
}
