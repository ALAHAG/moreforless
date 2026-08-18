<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * PLACEHOLDER PRODUCTS — safe to delete once the real catalogue exists.
 *
 * Six demo products per category, reusing the category photography, so the
 * grids and empty states can be exercised. The hero slide is real content and
 * lives in SiteContentSeeder.
 */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedProducts();
    }

    private function seedProducts(): void
    {
        $catalogue = [
            'women' => [
                ['Ribbed Knit Jumper', 34.99, 'Soft ribbed knit with a relaxed fit — layers easily over everything.'],
                ['High-Rise Straight Jeans', 44.99, 'Classic straight leg in a mid-wash denim that holds its shape.'],
                ['Everyday Cotton Tee', 12.99, 'Breathable cotton crew neck. Stock up in every colour.'],
                ['Longline Cardigan', 39.99, 'Open-front cardigan with deep pockets for cooler days.'],
                ['Pleated Midi Skirt', 29.99, 'Lightweight pleats that move well from work to weekend.'],
                ['Quilted Puffer Vest', 49.99, 'Warm without the bulk — ideal for layering through winter.'],
            ],
            'men' => [
                ['Oxford Button-Down Shirt', 32.99, 'Crisp cotton oxford that works for the office or the pub.'],
                ['Slim Chino Trousers', 42.99, 'Comfort-stretch chinos with a clean, tailored line.'],
                ['Heavyweight Crew Tee', 14.99, 'Substantial cotton that keeps its shape wash after wash.'],
                ['Zip-Through Hoodie', 44.99, 'Brushed fleece lining with a full-length zip.'],
                ['Merino Blend Jumper', 54.99, 'Fine-gauge knit that layers neatly under a jacket.'],
                ['Canvas Work Jacket', 64.99, 'Hard-wearing cotton canvas with a corduroy collar.'],
            ],
            'kids' => [
                ['Rainbow Stripe Tee', 9.99, 'Bright cotton tee built for playgrounds and paint.'],
                ['Fleece Track Pants', 18.99, 'Soft elastic waist with a cuffed ankle.'],
                ['Hooded Rain Jacket', 34.99, 'Water-resistant shell with a fold-away hood.'],
                ['Denim Overalls', 29.99, 'Adjustable straps that grow with them.'],
                ['Cotton Pyjama Set', 19.99, 'Breathable two-piece for warm and cool nights.'],
                ['School Polo 2-Pack', 16.99, 'Easy-care fabric that survives the whole term.'],
            ],
        ];

        foreach ($catalogue as $slug => $products) {
            $category = Category::where('slug', $slug)->first();

            if (! $category) {
                continue;
            }

            foreach ($products as $index => [$name, $price, $description]) {
                Product::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'price' => $price,
                        'description' => $description,
                        // Placeholder imagery — reuses the category photo.
                        'image_path' => $category->image_path,
                        'image_alt' => $name,
                        'sort_order' => $index + 1,
                        'is_published' => true,
                    ]
                );
            }
        }
    }
}
