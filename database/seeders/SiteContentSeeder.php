<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * Ports every hardcoded string from the original React site into the database.
 * Source of truth was src/components/site/*.tsx and src/routes/index.tsx.
 */
class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->publishSeedMedia();
        $this->seedSettings();
        $this->seedCategories();
        $this->seedHeroSlide();
    }

    private function seedSettings(): void
    {
        // putMissing, not putMany: seeding runs on every deploy to restore artwork,
        // and must never overwrite copy an editor has changed.
        Setting::putMissing([
            'site.name' => 'More For Less',
            'site.tagline' => 'More Style. Less Spend.',
            'site.logo' => 'site/logo.webp',

            'contact.email' => 'moreforless.au@gmail.com',
            'contact.phone' => '+61 494 787 141',
            'contact.location' => 'Laverton Market, Shed 2/14 Leakes Rd, Laverton North VIC 3026',
            'contact.map_url' => 'https://maps.app.goo.gl/dARC6JbLzp2Zcmce6',

            // Structured postal address — feeds the ClothingStore JSON-LD, which
            // is what puts a local business into Google's map results.
            'contact.street' => 'Laverton Market, Shed 2/14 Leakes Rd',
            'contact.locality' => 'Laverton North',
            'contact.region' => 'VIC',
            'contact.postcode' => '3026',

            'social.facebook' => 'https://www.facebook.com/moreforless.au',
            'social.instagram' => 'https://www.instagram.com/moreforless.au',
            // No TikTok account yet — null hides the link rather than shipping a dead one.
            'social.tiktok' => null,

            // Mobile hero fallback, used when no published slide has a mobile image.
            'hero.headline_primary' => 'More Value.',
            'hero.headline_secondary' => 'Less Spend.',
            'hero.intro' => 'Fashion deals for men, women & kids — trendy styles, great prices, everyday value.',
            'hero.cta_primary_label' => 'Discover Our Range',
            'hero.cta_primary_url' => '#categories',
            'hero.cta_secondary_label' => 'Follow Us',
            'hero.cta_secondary_url' => '#follow',
            'hero.strip' => 'Women • Men • Kids • Everyday Value',

            'categories_section.eyebrow' => 'Our range',
            'categories_section.heading' => 'Something for Everyone',
            'categories_section.intro' => 'Clothing for the whole family, with styles for everyday life and prices designed to give you more value.',

            'values.eyebrow' => 'The difference',
            'values.heading' => 'Why More For Less?',
            'values.cards' => [
                ['icon' => 'tag', 'title' => 'Great Value', 'description' => 'Quality clothing at prices designed to help your money go further.'],
                ['icon' => 'users', 'title' => 'Styles for Everyone', 'description' => 'Clothing options for women, men and children in one place.'],
                ['icon' => 'sparkles', 'title' => 'New Finds', 'description' => 'A changing selection of clothing and seasonal styles.'],
                ['icon' => 'shopping-bag', 'title' => 'Simple Shopping', 'description' => 'Straightforward clothing choices focused on value, comfort and style.'],
            ],

            'statement.image' => 'site/statement.jpg',
            'statement.image_alt' => 'Neatly folded neutral clothing on a warm background',
            'statement.heading' => "Looking good shouldn't have to cost more.",
            'statement.body' => 'At More For Less, we believe everyone should have access to clothing they enjoy wearing. We bring together affordable fashion, practical everyday pieces and great-value finds for the whole family.',
            'statement.footnote' => 'More choice. More value. More for less.',

            'about.eyebrow' => 'Our story',
            'about.heading' => 'About More For Less',
            'about.paragraphs' => [
                'More For Less is an Australian clothing brand focused on making fashion and everyday clothing more affordable for families.',
                'We believe customers should be able to find stylish, comfortable and practical clothing without stretching their budget.',
                'Our range covers women, men and kids, with a focus on value, variety and simple everyday style.',
            ],
            'about.badge' => 'Fashion for the family. Prices for real life.',

            'follow.eyebrow' => 'Stay in the loop',
            'follow.heading' => 'Follow More For Less',
            'follow.body' => 'Follow us to discover new arrivals, clothing inspiration, special finds and updates from More For Less.',
            'follow.cta_label' => 'Follow @MoreForLess',

            'contact_section.eyebrow' => 'Contact',
            'contact_section.heading' => 'Get in Touch',
            'contact_section.intro' => "Have a question about More For Less? We'd love to hear from you.",



            // Floating WhatsApp button. Left blank deliberately — the button
            // stays hidden until a real number is entered, since a chat link
            // to nowhere is worse than no button.
            'whatsapp.enabled' => true,
            'whatsapp.number' => '+61 494 787 141',
            'whatsapp.message' => 'Hi More For Less, I have a question about',
            'whatsapp.label' => 'Chat with us on WhatsApp',

            // Holding page. Flip site.coming_soon off in the admin to go live —
            // no code change or deploy needed at launch.
            'site.coming_soon' => true,
            'site.launch_at' => '2026-08-31 23:59',
            // Off by default: the hold is lifted by a person, not by the clock.
            'site.auto_launch' => false,
            'coming_soon.eyebrow' => 'Opening soon',
            'coming_soon.heading' => 'Our new site is on its way',
            'coming_soon.body' => 'We are busy photographing and listing the full range. In the meantime, come and see us at the market — or send us a message and we will help you find what you need.',
            'coming_soon.footnote' => 'More Value. Less Spend.',
            // "Visit us in store" band, directly under the hero slider.
            // Address and map link are reused from the contact settings so
            // there is only ever one copy of the address on the site.
            'store.enabled' => true,
            'store.eyebrow' => 'Visit us in store',
            'store.heading' => 'More Value. Less Spend.',
            'store.body' => 'Our best offers are in store. Come and see the full range at our stall — new stock every week, and prices you will not find online.',
            'store.hours' => '',
            'store.cta_label' => 'Get directions',
            // How discount badges read. The discount itself comes from
            // compare_at_price; this only controls presentation.
            'shop.discount_badge_format' => 'percent',
            'shop.show_compare_at_price' => true,

            'seo.title' => 'More For Less | Affordable Clothing for Women, Men & Kids',
            'seo.description' => 'Discover More For Less, an Australian clothing brand offering affordable fashion and everyday clothing for women, men and kids.',
        ]);
    }

    private function seedCategories(): void
    {
        $categories = [
            [
                'slug' => 'women',
                'name' => 'Women',
                'eyebrow' => 'Women',
                'heading' => 'For Her',
                'intro' => "From everyday basics to seasonal fashion, our women's collection focuses on comfortable, wearable styles at affordable prices.",
                'card_description' => 'Everyday fashion, seasonal styles and wardrobe essentials designed to look good without costing more.',
                'image_path' => 'categories/cat-women.jpg',
                'image_alt' => 'Woman wearing an everyday knit jumper and jeans',
                'highlight_cards' => [
                    ['title' => 'Everyday Essentials', 'description' => 'Simple, comfortable pieces that work with everything.'],
                    ['title' => 'Casual Style', 'description' => 'Relaxed looks for weekends, errands and catch-ups.'],
                    ['title' => 'Seasonal Fashion', 'description' => 'Fresh styles as the seasons change.'],
                ],
                'reverse' => false,
                'muted' => false,
                'sort_order' => 1,
                'show_in_menu' => true,
                'show_on_home' => true,
                'show_as_feature' => true,
            ],
            [
                'slug' => 'men',
                'name' => 'Men',
                'eyebrow' => 'Men',
                'heading' => 'For Him',
                'intro' => 'Practical, comfortable and easy-to-wear clothing for everyday life.',
                'card_description' => 'Comfortable, practical and stylish clothing for work, weekends and everyday wear.',
                'image_path' => 'categories/cat-men.jpg',
                'image_alt' => 'Man wearing a casual shirt and chinos',
                'highlight_cards' => [
                    ['title' => 'Everyday Wear', 'description' => 'Reliable staples for work and daily routines.'],
                    ['title' => 'Casual Essentials', 'description' => 'Easy pieces built for comfort and wear.'],
                    ['title' => 'Seasonal Styles', 'description' => 'Layers and lighter picks all year round.'],
                ],
                'reverse' => true,
                'muted' => true,
                'sort_order' => 2,
                'show_in_menu' => true,
                'show_on_home' => true,
                'show_as_feature' => true,
            ],
            [
                'slug' => 'kids',
                'name' => 'Kids',
                'eyebrow' => 'Kids',
                'heading' => 'For Kids',
                'intro' => 'Clothing made for busy days, growing kids and everyday adventures.',
                'card_description' => 'Comfortable and practical clothing made for growing, playing and everyday adventures.',
                'image_path' => 'categories/cat-kids.jpg',
                'image_alt' => 'Two children wearing colourful casual clothing',
                'highlight_cards' => [
                    ['title' => 'Boys', 'description' => 'Hard-wearing everyday favourites.'],
                    ['title' => 'Girls', 'description' => 'Bright, comfy styles for play and school.'],
                    ['title' => 'Everyday Essentials', 'description' => 'Basics that keep up with growing kids.'],
                ],
                'reverse' => false,
                'muted' => false,
                'sort_order' => 3,
                'show_in_menu' => true,
                'show_on_home' => true,
                'show_as_feature' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }
    }
    /**
     * The real banner. Image-only on purpose: the artwork already contains the
     * wordmark, headline and tagline, and it sits on a light background that
     * the veil-ink scrim would wash out. Desktop CTAs render below it instead.
     */
    private function seedHeroSlide(): void
    {
        HeroSlide::firstOrCreate(
            ['image_path' => 'slides/hero-banner.webp'],
            [
                'image_mobile_path' => null,
                'alt' => 'More For Less — More Value, Less Spend. Fashion deals for men, women and kids',
                'headline' => null,
                'subheadline' => null,
                'cta_label' => null,
                'cta_url' => null,
                'cta2_label' => null,
                'cta2_url' => null,
                'sort_order' => 1,
                'is_published' => true,
            ]
        );
    }

    /**
     * Copy the bundled seed artwork onto the configured media disk.
     *
     * The images cannot live in storage/app/public in git — Laravel ships a
     * .gitignore there containing "*" — so they are versioned under
     * database/seed-media and published here. This makes seeding sufficient on
     * its own: on a remote disk (S3) a fresh deploy ends up with both the
     * database rows and the files they point at.
     *
     * Existing files are never overwritten, so re-seeding cannot clobber
     * artwork an editor has since replaced.
     */
    private function publishSeedMedia(): void
    {
        $source = database_path('seed-media');

        if (! is_dir($source)) {
            return;
        }

        $disk = media_disk();

        foreach (\Illuminate\Support\Facades\File::allFiles($source) as $file) {
            // Windows produces backslashes here; object keys always use forward slashes.
            $target = str_replace(DIRECTORY_SEPARATOR, "/", $file->getRelativePathname());

            if ($disk->exists($target)) {
                continue;
            }

            $disk->put($target, file_get_contents($file->getPathname()));
        }
    }
}
