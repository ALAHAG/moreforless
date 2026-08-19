<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Only replace the address if it is still one we put there, so a real
        // edit is never overwritten.
        $placeholders = ['hello@moreforless.com.au', 'info@moreforless.com.au'];

        if (in_array(Setting::get('contact.email'), $placeholders, true)) {
            Setting::put('contact.email', 'moreforless.au@gmail.com');
        }

        // Same guard for the phone: the site shipped with a fake number, which
        // was also feeding the ClothingStore structured data.
        if (Setting::get('contact.phone') === '+61 3 9000 0000') {
            Setting::put('contact.phone', '+61 494 787 141');
        }

        // The WhatsApp button stays hidden until a number exists, so filling a
        // blank one in is safe; a number already set is left alone.
        if (blank(Setting::get('whatsapp.number'))) {
            Setting::put('whatsapp.number', '+61 494 787 141');
        }

        // Coming-soon mode. Added only when absent, so a site already live is
        // never dragged back behind the holding page by a deploy.
        Setting::putMissing([
            'site.coming_soon' => true,
            'site.launch_at' => '2026-08-31 09:00',
            'coming_soon.eyebrow' => 'Opening soon',
            'coming_soon.heading' => 'Our new site is on its way',
            'coming_soon.body' => 'We are busy photographing and listing the full range. In the meantime, come and see us at the market — or send us a message and we will help you find what you need.',
            'coming_soon.footnote' => 'More Value. Less Spend.',
        ]);
    }

    public function down(): void
    {
        Setting::query()->whereIn('key', [
            'site.coming_soon',
            'site.launch_at',
            'coming_soon.eyebrow',
            'coming_soon.heading',
            'coming_soon.body',
            'coming_soon.footnote',
        ])->delete();
    }
};
