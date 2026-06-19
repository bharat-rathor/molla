<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class XYZ extends Controller
{
    /**
     * Fetch active categories with subcategories (shared across all views).
     */
    private function getNavCategories()
    {
        return Category::with('subcategories')
            ->where('is_active', true)
            ->get();
    }

    public function index()
    {
        $navCategories = $this->getNavCategories();
        return view('users.index', compact('navCategories'));
    }

    public function category()
    {
        $categories = Category::with(['subcategories.products' => function ($q) {
            $q->where('is_active', true);
        }])->where('is_active', true)->get();

        $navCategories = $categories; // reuse for nav
        return view('users.category', compact('navCategories', 'categories'));
    }

    public function product()
    {
        $product = Product::where('is_active', true)->first();
        if ($product) {
            return redirect()->route('product.show', $product->slug);
        }
        $navCategories = $this->getNavCategories();
        return view('users.product', compact('navCategories'));
    }

    public function contact()
    {
        $navCategories = $this->getNavCategories();
        return view('users.contact', compact('navCategories'));
    }

    public function store(Request $r)
    {
        customer::create([
            'email'    => $r->email,
            'password' => Hash::make($r->password),
        ]);
        return back();
    }

    public function login(Request $request)
    {
        $requ = $request->only('email', 'password');
        if (Auth::guard('customer')->attempt($requ)) {
            return redirect('/');
        }
        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function logout()
    {
        Auth::guard('customer')->logout();
        return redirect('/');
    }
}
