<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Shared: active categories with subcategories for the nav header.
     */
    private function navCategories()
    {
        return Category::with('subcategories')->where('is_active', true)->get();
    }

    /**
     * Display the main shop/category listing page.
     */
    public function index()
    {
        $categories    = Category::with('subcategories')->where('is_active', true)->get();
        $navCategories = $categories;
        return view('users.category', compact('categories', 'navCategories'));
    }

    /**
     * Display a single category with its subcategories and products.
     */
    public function show(string $slug)
    {
        $category = Category::with(['subcategories' => function ($q) {
            $q->where('is_active', true)->with(['products' => function ($p) {
                $p->where('is_active', true)->orderBy('name');
            }]);
        }])->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $navCategories = $this->navCategories();
        $allCategories = $navCategories;

        return view('users.category_show', compact('category', 'allCategories', 'navCategories'));
    }

    /**
     * Display products for a specific subcategory.
     */
    public function subcategory(string $slug)
    {
        $subcategory = Subcategory::with([
            'category.subcategories.products',
            'products' => function ($q) {
                $q->where('is_active', true)->orderBy('name');
            },
        ])->where('slug', $slug)->where('is_active', true)->firstOrFail();

        $navCategories = $this->navCategories();
        $allCategories = $navCategories;

        return view('users.subcategory_show', compact('subcategory', 'allCategories', 'navCategories'));
    }

    /**
     * Display a single product detail page.
     */
    public function productShow(string $slug)
    {
        $product = Product::with(['subcategory.category'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Get related products from the same subcategory
        $relatedProducts = Product::where('subcategory_id', $product->subcategory_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->limit(4)
            ->get();

        $navCategories = $this->navCategories();
        $allCategories = $navCategories;

        return view('users.product', compact('product', 'relatedProducts', 'allCategories', 'navCategories'));
    }
}
