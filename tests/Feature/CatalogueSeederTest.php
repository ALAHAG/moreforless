<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\CatalogueSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Concerns\SiteIsLive;
use Tests\TestCase;

class CatalogueSeederTest extends TestCase
{
    use RefreshDatabase, SiteIsLive;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(config('site.media_disk'));
        $this->seed(SiteContentSeeder::class);
        $this->siteIsLive();
    }

    public function test_every_catalogue_image_is_bundled(): void
    {
        foreach (CatalogueSeeder::CATALOGUE as $category => $products) {
            foreach ($products as $product) {
                foreach ([CatalogueSeeder::imagePath($category, $product[0]), ...($product[5] ?? [])] as $path) {
                    $this->assertFileExists(database_path("seed-media/{$path}"));
                }
            }
        }
    }

    public function test_it_seeds_every_product_on_sale_with_its_images_published(): void
    {
        $this->seed(CatalogueSeeder::class);

        $expected = array_sum(array_map('count', CatalogueSeeder::CATALOGUE));
        $this->assertSame($expected, Product::count());

        foreach (Product::all() as $product) {
            $this->assertTrue($product->hasDiscount(), "{$product->name} has no discount");
            $this->assertGreaterThanOrEqual(20, (float) $product->price);
            $this->assertLessThanOrEqual(35, (float) $product->price);
            $this->assertGreaterThanOrEqual(60, (float) $product->compare_at_price);
            $this->assertLessThanOrEqual(90, (float) $product->compare_at_price);

            Storage::disk(config('site.media_disk'))->assertExists($product->image_path);
        }
    }

    public function test_seeded_product_page_shows_the_discount(): void
    {
        $this->seed(CatalogueSeeder::class);

        $this->get('/kids/ruffle-pinafore-dress-set')
            ->assertOk()
            ->assertSee('Ruffle Pinafore Dress Set')
            ->assertSee('$29.99')
            ->assertSee('$69.99')
            ->assertSee('-57%');
    }

    public function test_re_running_never_overwrites_an_edited_product(): void
    {
        $this->seed(CatalogueSeeder::class);
        Product::where('slug', 'velour-joggers')->update(['price' => 19.99]);

        $this->seed(CatalogueSeeder::class);

        $this->assertSame('19.99', Product::where('slug', 'velour-joggers')->value('price'));
    }
}
