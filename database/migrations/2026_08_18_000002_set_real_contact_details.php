<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Replace the placeholder contact and social values that shipped with the
     * original React site. Only values still equal to the placeholder are
     * touched, so anything already edited in the admin is left alone.
     */
    public function up(): void
    {
        $replacements = [
            'social.facebook' => ['https://facebook.com/yourpage', 'https://www.facebook.com/moreforless.au'],
            'social.instagram' => ['https://instagram.com/yourhandle', 'https://www.instagram.com/moreforless.au'],
            'social.tiktok' => ['https://tiktok.com/@yourhandle', null],
            'contact.email' => ['hello@moreforless.com.au', 'info@moreforless.com.au'],
            'contact.location' => ['Victoria, Australia', 'Laverton Market, Shed 2/14 Leakes Rd, Laverton North VIC 3026'],
        ];

        foreach ($replacements as $key => [$placeholder, $real]) {
            if (Setting::get($key) === $placeholder) {
                Setting::put($key, $real);
            }
        }

        // New keys — added only when absent.
        $additions = [
            'contact.map_url' => 'https://maps.app.goo.gl/dARC6JbLzp2Zcmce6',
            'contact.street' => 'Laverton Market, Shed 2/14 Leakes Rd',
            'contact.locality' => 'Laverton North',
            'contact.region' => 'VIC',
            'contact.postcode' => '3026',
        ];

        Setting::putMissing($additions);
    }

    public function down(): void
    {
        // Deliberately empty: reverting would restore placeholder contact
        // details onto a live site, which is worse than leaving real ones.
    }
};
