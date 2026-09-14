<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * The first real product range.
 *
 * Every product launches on sale: price is what the customer pays and
 * compare_at_price is the struck-through original, which is what makes the
 * discount badge render.
 *
 * Images are versioned under database/seed-media/products/{category}/{slug}.webp
 * — already optimised to WebP — and published onto the media disk here, so this
 * seeder is sufficient on its own whether it runs from DatabaseSeeder on a fresh
 * install or from its migration on an existing site.
 *
 * Existing slugs are never touched, so anything an editor has changed since
 * survives a re-run.
 */
class CatalogueSeeder extends Seeder
{
    /**
     * category slug => list of [name, price, compare_at_price, description, image alt, extra gallery images].
     *
     * The cover image path is derived from the category and name, so the
     * files in seed-media must be named after Str::slug($name).
     */
    public const CATALOGUE = [
        'women' => [
            ['Contrast Knit Midi Dress', 32.99, 79.99, 'Black rib-knit midi dress with a cream mock neck, cuffs and waistband. Polished for work, easy for weekends.', 'Woman wearing a black rib-knit midi dress with cream contrast trim'],
            ['Cropped Puffer Jacket', 34.99, 89.99, 'Lightweight padded jacket with a high funnel collar, in soft pink, mint or powder blue.', 'Three women wearing cropped puffer jackets in pink, mint and powder blue'],
            ['Ribbed Turtleneck Top', 22.99, 64.99, 'Fitted navy turtleneck in a fine rib. Layers neatly under a blazer or pairs with tailored trousers.', 'Woman wearing a navy ribbed turtleneck with cream trousers'],
            ['Tailored Beige Blazer', 34.99, 84.99, 'Single-breasted blazer in soft beige with a relaxed tailored fit. Smart over a cami or a tee.', 'Woman wearing a beige blazer over a cream top with grey trousers'],
            ['Diamond Quilted Puffer Jacket', 34.99, 89.99, 'Glossy black puffer with diamond quilting and a stand collar. Warm through winter without the bulk.', 'Woman wearing a black diamond-quilted puffer jacket with jeans'],
            ['Printed Lounge Pants', 24.99, 64.99, 'Soft, relaxed lounge pants in playful prints: polka dot, pink floral or navy paisley. Made for slow mornings.', 'Three women relaxing at home in printed lounge pants'],
            ['Stripe Trim Turtleneck Jumper', 29.99, 69.99, 'Charcoal turtleneck jumper with a cream chest stripe and matching sleeve detail.', 'Woman wearing a charcoal turtleneck jumper with a cream stripe'],
            ['Relaxed Black Blazer', 34.99, 84.99, 'Easy black blazer that sharpens a knit dress, jeans or trousers in seconds.', 'Woman wearing a black blazer over a black and cream knit midi dress'],
            ['Brushed Knit Longline Coat', 34.99, 89.99, 'Fluffy brushed-knit coat in bright aqua with a button front. A cheerful layer for cool days.', 'Woman wearing a long aqua brushed-knit coat with grey trousers'],
            ['Classic Button Cardigan', 27.99, 69.99, 'V-neck button cardigan in heather grey, plain or with a soft print. Easy over a blouse or tee.', 'Two women wearing grey button-front cardigans'],
            ['Fair Isle Fluffy Cardigan', 29.99, 74.99, 'Cosy fluffy-knit cardigan with a red and white snowflake pattern. Festive, soft and warm.', 'Woman wearing a white fluffy cardigan with a red Fair Isle snowflake pattern'],
            ['Cable Knit Jumper', 29.99, 69.99, 'Relaxed cable-knit turtleneck in dusty pink, shown with cardigans in cornflower blue and cocoa.', 'Three women wearing knitwear in blue, dusty pink and brown'],
            ['Jacquard Knit Cardigan', 32.99, 79.99, 'Statement cardigan in a bold jacquard knit: zebra, chocolate or camel. Great over all-black.', 'Four women wearing patterned jacquard knit cardigans'],
            ['Single-Breasted Blazer', 34.99, 89.99, 'Sharp tailored blazer in black, navy or grey. Work-ready with trousers, relaxed with jeans.', 'Three women wearing tailored blazers in black, navy and grey'],
            ['Contrast Collar Teddy Jacket', 32.99, 84.99, 'Cream teddy-knit jacket with a black contrast collar. Cosy texture with a clean, smart finish.', 'Woman wearing a cream teddy jacket with a black collar and grey trousers'],
            ['Geometric Knit Jumper', 27.99, 69.99, 'Crew-neck jumper with an all-over geometric knit and sporty stripes down the sleeves.', 'Three women wearing geometric pattern knit jumpers'],
            ['Graphic Mock Neck Jumper', 26.99, 64.99, 'Grey mock-neck jumper with a bold black graphic knit. Relaxed with trousers and sneakers.', 'Woman wearing a grey mock-neck jumper with a black graphic motif'],
            ['Cream Cape Jacket', 34.99, 89.99, 'Soft textured cape jacket in cream with a wide collar. An elegant layer over black knitwear.', 'Woman wearing a cream cape jacket over a black turtleneck'],
            ['Oversized Pattern Cardigan', 29.99, 74.99, 'Oversized knit cardigan with an all-over pattern and dark trim, in cream or camel.', 'Two women wearing oversized patterned cardigans in cream and camel'],
            ['Marle Grey Joggers', 22.99, 64.99, 'Soft grey marle joggers with a drawstring waist and cuffed ankle. Comfy from gym to coffee run.', 'Woman wearing grey marle joggers with a white tank top'],
            ['Velour Joggers', 24.99, 64.99, 'Plush black velour joggers with an elastic waist. Lounge comfort that still looks put together.', 'Woman wearing black velour joggers with a black turtleneck'],
            ['Lace-Up Turtleneck Top', 24.99, 69.99, 'Fitted cream turtleneck with a black lace-up bow at the front. Pretty with tailored black trousers.', 'Woman wearing a cream turtleneck with a black lace-up detail'],
            ['Longline Knit Cardigan', 27.99, 74.99, 'Relaxed oatmeal cardigan with a deep V-neck and button front. Layers over everything.', 'Woman wearing a long oatmeal knit cardigan with black trousers'],
            ['Cosy Shawl Wrap', 32.99, 84.99, 'Plush wraps and shawl cardigans in cream and camel. Cosy statement layers for winter.', 'Three women wearing cosy cream and camel wraps'],
            ['Faux Fur Trim Wrap', 34.99, 89.99, 'Blanket-soft wrap with faux fur trim, in camel check or winter white.', 'Three women wearing faux fur trimmed wraps and knitwear'],
            ['Wide-Leg Pull-On Trousers', 26.99, 69.99, 'Emerald wide-leg trousers with an elastic waist and side stripe. Breezy with a knit tank and sneakers.', 'Woman wearing emerald green wide-leg trousers with a cream knit tank'],
            ['Colour Block Track Set', 32.99, 79.99, 'Zip-up track jacket and matching leggings in bold colour-block panels: red, blush or navy.', 'Three women walking in colour-block track jackets and leggings'],
        ],
        'men' => [
            ['Checkerboard Knit Jumper', 29.99, 74.99, 'Crew-neck jumper with a tonal checkerboard knit, in cream or chocolate brown.', 'Two men wearing checkerboard knit jumpers in cream and brown'],
            ['Chest Stripe Crew Jumper', 27.99, 69.99, 'Crew-neck knit with a bold stripe across the chest, in cream, black or charcoal.', 'Three men wearing crew-neck jumpers with a chest stripe'],
            ['Colour Block Knit Jumper', 29.99, 74.99, 'Textured crew-neck with a contrast colour-block panel, in navy, olive or cream.', 'Three men wearing colour-block textured knit jumpers'],
            ['Striped Crew Neck Jumper', 24.99, 64.99, 'Classic horizontal stripe jumper in navy, camel or sky blue. An easy everyday staple.', 'Three men wearing striped jumpers in navy, camel and sky blue'],
            ['Vertical Stripe Knit Jumper', 27.99, 69.99, 'Crew-neck jumper with vertical stripe panels, in sage, black or brown.', 'Three men wearing vertical stripe knit jumpers'],
            ['Graphic Stripe Jumper', 26.99, 64.99, 'Sporty crew-neck knit with bold white stripes, in black or light grey.', 'Two men wearing crew-neck jumpers with white graphic stripes'],
            ['Textured Badge Jumper', 25.99, 64.99, 'Soft textured crew-neck with a small chest badge, in charcoal, sage or cream.', 'Three men wearing textured crew-neck jumpers'],
            ['Half-Zip Stripe Jumper', 29.99, 74.99, 'Quarter-zip knit with a single chest stripe. Smart-casual in grey, cream or black.', 'Three men wearing half-zip jumpers with a chest stripe'],
            ['Cable Knit Crew Jumper', 29.99, 79.99, 'Chunky cable-knit crew-neck in charcoal, grey or white. A winter classic.', 'Three men wearing cable-knit jumpers in charcoal, grey and white'],
            ['Striped Zip Knit Jacket', 32.99, 84.99, 'Full-zip knit jacket with bold horizontal stripes. A warmer, smarter alternative to a hoodie.', 'Three men wearing black zip-up knit jackets, two with white stripes'],
            ['Jacquard Zip Knit Jacket', 34.99, 89.99, 'Full-zip jacquard knit with a funnel neck, in black, cream or grey.', 'Three men wearing patterned zip-up knit jackets'],
            ['Patterned Half-Zip Jumper', 29.99, 79.99, 'Quarter-zip jumper with an all-over knit motif, in charcoal, cream or rust brown.', 'Three men wearing patterned half-zip jumpers'],
            ['Grid Knit Zip Jacket', 32.99, 84.99, 'Zip-through knit with a windowpane grid pattern and a small chest badge.', 'Three men wearing grid pattern zip-through knit jackets'],
            ['Twin Stripe Half-Zip Jumper', 31.99, 79.99, 'Chunky half-zip knit with twin cream stripes, in grey, brown or black.', 'Three men wearing half-zip jumpers with two cream stripes'],
            ['Zip-Through Knit Jacket', 34.99, 89.99, 'Clean zip-through knit jacket with a small embroidered chest detail, in black, grey or pinstripe.', 'Three men wearing zip-through knit jackets'],
            ['Diagonal Knit Half-Zip Jumper', 31.99, 84.99, 'Half-zip jumper with a diagonal line knit and contrast collar, in charcoal, taupe or black.', 'Three men wearing half-zip jumpers with a diagonal knit pattern'],
        ],
        'kids' => [
            ['Ruffle Pinafore Dress Set', 29.99, 69.99, 'Black knit pinafore with ruffle straps and gold buttons over a cream mock-neck top. Sweet for school or special days.', 'Girl wearing a black ruffle pinafore dress over a cream top', ['products/kids/ruffle-pinafore-dress-set-2.webp']],
        ],
    ];

    public function run(): void
    {
        foreach (self::CATALOGUE as $categorySlug => $products) {
            $category = Category::where('slug', $categorySlug)->first();

            if (! $category) {
                continue;
            }

            foreach ($products as $index => $product) {
                [$name, $price, $compareAtPrice, $description, $alt] = $product;
                $gallery = $product[5] ?? [];

                $slug = Str::slug($name);
                $imagePath = self::imagePath($categorySlug, $name);

                foreach ([$imagePath, ...$gallery] as $path) {
                    $this->publish($path);
                }

                Product::firstOrCreate(
                    ['slug' => $slug],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'price' => $price,
                        'compare_at_price' => $compareAtPrice,
                        'description' => $description,
                        'image_path' => $imagePath,
                        'image_alt' => $alt,
                        'gallery' => $gallery === [] ? null : [['colour' => null, 'images' => $gallery]],
                        'sort_order' => $index + 1,
                        'is_published' => true,
                    ]
                );
            }
        }
    }

    public static function imagePath(string $categorySlug, string $name): string
    {
        return "products/{$categorySlug}/".Str::slug($name).'.webp';
    }

    /** Copies one bundled image onto the media disk, never overwriting. */
    private function publish(string $path): void
    {
        $disk = media_disk();
        $source = database_path("seed-media/{$path}");

        if ($disk->exists($path) || ! is_file($source)) {
            return;
        }

        $disk->put($path, file_get_contents($source));
    }
}
