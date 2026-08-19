<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroSlide;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'slides' => HeroSlide::published()->ordered()->get(),
            'categories' => Category::onHome()->ordered()->get(),
            'featured' => Category::featured()->ordered()->get(),
        ]);
    }

    public function category(Category $category): View
    {
        return view('pages.category', [
            'category' => $category,
            'products' => $category->publishedProducts()->with('category')->get(),
        ]);
    }
}
