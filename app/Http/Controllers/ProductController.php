<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ProductController extends Controller
{
    public function show(Category $category, Product $product): View
    {
        // Route model binding resolves each slug independently, so a product
        // could otherwise be reached under any category's URL — duplicate
        // content, and a 200 for a URL that should not exist.
        if ($product->category_id !== $category->id) {
            throw new NotFoundHttpException;
        }

        if (! $product->is_published) {
            throw new NotFoundHttpException;
        }

        return view('pages.product', [
            'category' => $category,
            'product' => $product,
            'variants' => $product->availableVariants(),
            'related' => $category->publishedProducts()->with('category')
                ->whereKeyNot($product->getKey())
                ->limit(4)
                ->get(),
        ]);
    }
}
