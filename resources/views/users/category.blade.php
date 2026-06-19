@extends('users.layout')
@section('content')

<main class="main">
    {{-- Page Header --}}
    <div class="page-header text-center" style="background-image: url('assets/images/page-header-bg.jpg')">
        <div class="container">
            <h1 class="page-title">All Categories <span>Shop</span></h1>
        </div>
    </div>

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="breadcrumb-nav mb-2">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Shop</li>
            </ol>
        </div>
    </nav>

    <div class="page-content">
        <div class="container">
            <div class="row">

                {{-- ===== MAIN CONTENT col-lg-9 ===== --}}
                <div class="col-lg-9">

                    {{-- CATEGORIES GRID with images --}}
                    @if(isset($categories) && $categories->count())
                        <h2 class="section-title text-left mb-3" style="font-size:1.6rem;">Browse Categories</h2>
                        <div class="row mb-5">
                            @foreach($categories as $cat)
                            <div class="col-6 col-md-4 col-lg-4 mb-4">
                                <a href="{{ route('category.show', $cat->slug) }}" class="text-decoration-none">
                                    <div class="product product-7 text-center" style="border:1px solid #ebebeb; border-radius:4px; overflow:hidden; transition: box-shadow .2s;">
                                        <figure class="product-media" style="margin:0; background:#f8f8f8; height:200px; overflow:hidden;">
                                            <img src="{{ $cat->image ?? 'assets/images/products/product-4.jpg' }}"
                                                 alt="{{ $cat->name }}"
                                                 class="product-image"
                                                 style="width:100%; height:200px; object-fit:cover; transition: transform .3s;">
                                        </figure>
                                        <div class="product-body" style="padding:12px;">
                                            <h3 class="product-title" style="font-size:1rem; margin-bottom:4px;">
                                                {{ $cat->name }}
                                            </h3>
                                            <div class="product-cat" style="font-size:.82rem; color:#999;">
                                                {{ $cat->subcategories->count() }} subcategories
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>

                        {{-- RECENT PRODUCTS from all categories --}}
                        <h2 class="section-title text-left mb-3" style="font-size:1.6rem;">Featured Products</h2>
                        <div class="toolbox mb-2">
                            <div class="toolbox-left">
                                <div class="toolbox-info">
                                    @php
                                        $allProducts = $categories->flatMap(fn($c) =>
                                            $c->subcategories->flatMap(fn($s) => $s->products->where('is_active', true))
                                        )->take(9);
                                    @endphp
                                    Showing <span>{{ $allProducts->count() }}</span> Featured Products
                                </div>
                            </div>
                            <div class="toolbox-right">
                                <div class="toolbox-layout">
                                    <a href="#" class="btn-layout active">
                                        <svg width="16" height="10"><rect x="0" y="0" width="4" height="4"/><rect x="6" y="0" width="4" height="4"/><rect x="12" y="0" width="4" height="4"/><rect x="0" y="6" width="4" height="4"/><rect x="6" y="6" width="4" height="4"/><rect x="12" y="6" width="4" height="4"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="products mb-3">
                            <div class="row justify-content-start">
                                @foreach($allProducts as $product)
                                <div class="col-6 col-md-4 col-lg-4">
                                    <div class="product product-7 text-center">
                                        <figure class="product-media">
                                            @if($product->stock == 0)
                                                <span class="product-label label-out">Out of Stock</span>
                                            @elseif($loop->index < 3)
                                                <span class="product-label label-new">New</span>
                                            @endif

                                            <a href="{{ route('subcategory.show', $product->subcategory->slug) }}">
                                                <img src="{{ $product->image ?? 'assets/images/products/product-4.jpg' }}"
                                                     alt="{{ $product->name }}"
                                                     class="product-image"
                                                     style="height:240px; object-fit:cover; width:100%;">
                                            </a>

                                            <div class="product-action-vertical">
                                                <a href="#" class="btn-product-icon btn-wishlist btn-expandable"><span>add to wishlist</span></a>
                                                <a href="#" class="btn-product-icon btn-quickview" title="Quick view"><span>Quick view</span></a>
                                                <a href="#" class="btn-product-icon btn-compare" title="Compare"><span>Compare</span></a>
                                            </div>

                                            <div class="product-action">
                                                <a href="#" class="btn-product btn-cart"><span>add to cart</span></a>
                                            </div>
                                        </figure>

                                        <div class="product-body">
                                            <div class="product-cat">
                                                <a href="{{ route('subcategory.show', $product->subcategory->slug) }}">
                                                    {{ $product->subcategory->name }}
                                                </a>
                                            </div>
                                            <h3 class="product-title">
                                                <a href="{{ route('subcategory.show', $product->subcategory->slug) }}">
                                                    {{ $product->name }}
                                                </a>
                                            </h3>
                                            <div class="product-price">
                                                @if($product->stock == 0)
                                                    <span class="out-price">₹{{ number_format($product->price, 2) }}</span>
                                                @else
                                                    ₹{{ number_format($product->price, 2) }}
                                                @endif
                                            </div>
                                            <div class="ratings-container">
                                                <div class="ratings">
                                                    <div class="ratings-val" style="width: {{ rand(40,100) }}%;"></div>
                                                </div>
                                                <span class="ratings-text">( {{ rand(0, 30) }} Reviews )</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="text-center mt-2 mb-4">
                            <p class="text-muted">Browse a category above to see all products</p>
                        </div>

                    @else
                        <div class="alert alert-info mt-4">No categories found.</div>
                    @endif

                </div>{{-- End col-lg-9 --}}

                {{-- ===== SIDEBAR col-lg-3 ===== --}}
                <aside class="col-lg-3 order-lg-first">
                    <div class="sidebar sidebar-shop">

                        <div class="widget widget-clean">
                            <label>Filters:</label>
                            <a href="#" class="sidebar-filter-clear">Clean All</a>
                        </div>

                        {{-- Category list --}}
                        <div class="widget widget-collapsible">
                            <h3 class="widget-title">
                                <a data-toggle="collapse" href="#widget-1" role="button" aria-expanded="true" aria-controls="widget-1">
                                    Category
                                </a>
                            </h3>
                            <div class="collapse show" id="widget-1">
                                <div class="widget-body">
                                    <div class="filter-items filter-items-count">
                                        @if(isset($categories))
                                            @foreach($categories as $cat)
                                            <div class="filter-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="cat-{{ $cat->id }}">
                                                    <label class="custom-control-label" for="cat-{{ $cat->id }}">
                                                        <a href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a>
                                                    </label>
                                                </div>
                                                <span class="item-count">{{ $cat->subcategories->sum(fn($s) => $s->products->where('is_active', true)->count()) }}</span>
                                            </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Price Filter --}}
                        <div class="widget widget-collapsible">
                            <h3 class="widget-title">
                                <a data-toggle="collapse" href="#widget-5" role="button" aria-expanded="true" aria-controls="widget-5">
                                    Price
                                </a>
                            </h3>
                            <div class="collapse show" id="widget-5">
                                <div class="widget-body">
                                    <div class="filter-price">
                                        <div class="filter-price-text">
                                            Price Range: <span id="filter-price-range"></span>
                                        </div>
                                        <div id="price-slider"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Colour --}}
                        <div class="widget widget-collapsible">
                            <h3 class="widget-title">
                                <a data-toggle="collapse" href="#widget-3" role="button" aria-expanded="true" aria-controls="widget-3">
                                    Colour
                                </a>
                            </h3>
                            <div class="collapse show" id="widget-3">
                                <div class="widget-body">
                                    <div class="filter-colors">
                                        <a href="#" style="background:#b87145;"><span class="sr-only">Brown</span></a>
                                        <a href="#" style="background:#f0c04a;"><span class="sr-only">Yellow</span></a>
                                        <a href="#" style="background:#333333;"><span class="sr-only">Black</span></a>
                                        <a href="#" class="selected" style="background:#cc3333;"><span class="sr-only">Red</span></a>
                                        <a href="#" style="background:#3399cc;"><span class="sr-only">Blue</span></a>
                                        <a href="#" style="background:#669933;"><span class="sr-only">Green</span></a>
                                        <a href="#" style="background:#f2719c;"><span class="sr-only">Pink</span></a>
                                        <a href="#" style="background:#ebebeb;"><span class="sr-only">White</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </aside>

            </div>
        </div>
    </div>
</main>

@endsection