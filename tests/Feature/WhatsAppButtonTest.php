<?php

namespace Tests\Feature;

use App\Models\Setting;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SiteIsLive;
use Tests\TestCase;

class WhatsAppButtonTest extends TestCase
{
    use RefreshDatabase, SiteIsLive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
        $this->siteIsLive();
    }

    public function test_it_is_hidden_until_a_number_is_set(): void
    {
        // A real number now ships in the seeder, so clear it: the behaviour
        // under test is that no number means no button.
        Setting::put('whatsapp.number', '');

        $this->get('/')->assertOk()->assertDontSee('wa.me', escape: false);
    }

    public function test_it_renders_once_a_number_is_set(): void
    {
        Setting::put('whatsapp.number', '+61 400 123 456');

        $this->get('/')
            ->assertOk()
            ->assertSee('https://wa.me/61400123456', escape: false)
            ->assertSee('Chat with us on WhatsApp');
    }

    public function test_the_number_is_reduced_to_digits(): void
    {
        // wa.me rejects spaces, plus signs and dashes.
        Setting::put('whatsapp.number', '+61 (400) 123-456');

        $this->get('/')
            ->assertOk()
            ->assertSee('wa.me/61400123456', escape: false);
    }

    public function test_the_prefilled_message_is_url_encoded(): void
    {
        Setting::putMany([
            'whatsapp.number' => '61400123456',
            'whatsapp.message' => 'Hi there, do you have this in size 12?',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('text=Hi%20there%2C%20do%20you%20have%20this%20in%20size%2012%3F', escape: false);
    }

    public function test_a_blank_message_produces_a_link_with_no_text_parameter(): void
    {
        Setting::putMany([
            'whatsapp.number' => '61400123456',
            'whatsapp.message' => '',
        ]);

        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('https://wa.me/61400123456"', $html);
        $this->assertStringNotContainsString('?text=', $html);
    }

    public function test_it_can_be_switched_off(): void
    {
        Setting::putMany([
            'whatsapp.number' => '61400123456',
            'whatsapp.enabled' => false,
        ]);

        $this->get('/')->assertOk()->assertDontSee('wa.me', escape: false);
    }

    public function test_the_label_is_editable_and_used_as_the_accessible_name(): void
    {
        Setting::putMany([
            'whatsapp.number' => '61400123456',
            'whatsapp.label' => 'Message us on WhatsApp',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('aria-label="Message us on WhatsApp"', escape: false);
    }

    public function test_it_appears_on_every_public_page(): void
    {
        Setting::put('whatsapp.number', '61400123456');

        foreach (['/', '/women', '/men', '/kids'] as $url) {
            $this->get($url)->assertOk()->assertSee('wa.me/61400123456', escape: false);
        }
    }

    public function test_the_toast_lifts_clear_of_the_button(): void
    {
        // Both occupy the bottom-right corner; the toast must not be covered.
        Setting::put('whatsapp.number', '61400123456');

        $this->post('/contact', [
            'name' => 'Jamie',
            'email' => 'jamie@example.com',
            'message' => 'A question about sizing please.',
        ]);

        $this->get('/')->assertOk()->assertSee('bottom-28', escape: false);
    }

    public function test_the_toast_sits_low_when_there_is_no_button(): void
    {
        $this->post('/contact', [
            'name' => 'Jamie',
            'email' => 'jamie@example.com',
            'message' => 'A question about sizing please.',
        ]);

        $this->get('/')->assertOk()->assertSee('bottom-5', escape: false);
    }
}
