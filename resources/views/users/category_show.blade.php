@extends('users.layout')

@section('content')

<main class="main">

    {{-- Page Header --}}
    <div class="page-header text-center" style="background-image: url('{{ $category->image ?? 'assets/images/page-header-bg.jpg' }}'); background-size: cover; background-position: center;">
        <div class="container" style="background: rgba(0,0,0,0.45); padding: 30px; border-radius: 4px;">
            <h1 class="page-title" style="color:#fff;">{{ $category->name }}<span style="display:block; font-size:.85rem; font-weight:400; opacity:.8;">{{ $category->description }}</span></h1>
        </div>
    </div>

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="breadcrumb-nav mb-2">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="/category">Shop</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
            </ol>
        </div>
    </nav>

    <div class="page-content">
        <div class="container">
            <div class="row">

                {{-- ===== LEFT SIDEBAR ===== --}}
                <aside class="col-lg-3 order-lg-first">
                    <div class="sidebar sidebar-shop">

                        <div class="widget widget-clean">
                            <label>Filters:</label>
                            <a href="#" class="sidebar-filter-clear">Clean All</a>
                        </div>

                        {{-- All categories --}}
                        <div class="widget widget-collapsible">
                            <h3 class="widget-title">
                                <a data-toggle="collapse" href="#widget-cats" role="button" aria-expanded="true">All Categories</a>
                            </h3>
                            <div class="collapse show" id="widget-cats">
                                <div class="widget-body">
                                    <div class="filter-items filter-items-count">
                                        @foreach($allCategories as $cat)
                                        <div class="filter-item">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="cat-{{ $cat->id }}"
                                                    {{ $cat->id == $category->id ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="cat-{{ $cat->id }}">
                                                    <a href="{{ route('category.show', $cat->slug) }}"
                                                       style="{{ $cat->id == $category->id ? 'font-weight:700; color:#cc9966;' : '' }}">
                                                        {{ $cat->name }}
                                                    </a>
                                                </label>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Subcategories of current category --}}
                        <div class="widget widget-collapsible">
                            <h3 class="widget-title">
                                <a data-toggle="collapse" href="#widget-subs" role="button" aria-expanded="true">{{ $category->name }}</a>
                            </h3>
                            <div class="collapse show" id="widget-subs">
                                <div class="widget-body">
                                    <div class="filter-items filter-items-count">
                                        @foreach($category->subcategories as $sub)
                                        <div class="filter-item">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="sub-{{ $sub->id }}">
                                                <label class="custom-control-label" for="sub-{{ $sub->id }}">
                                                    <a href="{{ route('subcategory.show', $sub->slug) }}">{{ $sub->name }}</a>
                                                </label>
                                            </div>
                                            <span class="item-count">{{ $sub->products->count() }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Colour --}}
                        <div class="widget widget-collapsible">
                            <h3 class="widget-title">
                                <a data-toggle="collapse" href="#widget-colour" role="button" aria-expanded="true">Colour</a>
                            </h3>
                            <div class="collapse show" id="widget-colour">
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

                        {{-- Price --}}
                        <div class="widget widget-collapsible">
                            <h3 class="widget-title">
                                <a data-toggle="collapse" href="#widget-price" role="button" aria-expanded="true">Price</a>
                            </h3>
                            <div class="collapse show" id="widget-price">
                                <div class="widget-body">
                                    <div class="filter-price">
                                        <div class="filter-price-text">Price Range: <span id="filter-price-range"></span></div>
                                        <div id="price-slider"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </aside>{{-- End sidebar --}}

                {{-- ===== MAIN PRODUCTS COLUMN ===== --}}
                <div class="col-lg-9">

                    {{-- SUBCATEGORY IMAGE TILES --}}
                    <div class="row mb-4">
                        @foreach($category->subcategories as $sub)
                        <div class="col-6 col-md-4 mb-3">
                            <a href="{{ route('subcategory.show', $sub->slug) }}" class="d-block text-decoration-none">
                                <div style="border-radius:4px; overflow:hidden; position:relative; height:130px; background:#f5f5f5; box-shadow:0 1px 6px rgba(0,0,0,.08);">
                                    <img src="{{ $sub->image ?? 'assets/images/products/product-4.jpg' }}"
                                         alt="{{ $sub->name }}"
                                         style="width:100%; height:130px; object-fit:cover; opacity:.85; transition:opacity .2s;">
                                    <div style="position:absolute; bottom:0; left:0; right:0; background:linear-gradient(transparent, rgba(0,0,0,.65)); padding:10px 12px;">
                                        <span style="color:#fff; font-weight:600; font-size:.92rem;">{{ $sub->name }}</span>
                                        <span style="color:rgba(255,255,255,.75); font-size:.76rem; display:block;">{{ $sub->products->count() }} products</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>

                    {{-- Toolbox --}}
                    @php $totalProducts = $category->subcategories->sum(fn($s) => $s->products->count()); @endphp
                    <div class="toolbox">
                        <div class="toolbox-left">
                            <div class="toolbox-info">
                                Showing <span>{{ $totalProducts }}</span> Products in <strong>{{ $category->name }}</strong>
                            </div>
                        </div>
                        <div class="toolbox-right">
                            <div class="toolbox-sort">
                                <label for="sortby">Sort by:</label>
                                <div class="select-custom">
                                    <select name="sortby" id="sortby" class="form-control">
                                        <option value="popularity" selected>Most Popular</option>
                                        <option value="rating">Most Rated</option>
                                        <option value="date">Newest</option>
                                    </select>
                                </div>
                            </div>
                            <div class="toolbox-layout">
                                <a href="#" class="btn-layout active">
                                    <svg width="16" height="10"><rect x="0" y="0" width="4" height="4"/><rect x="6" y="0" width="4" height="4"/><rect x="12" y="0" width="4" height="4"/><rect x="0" y="6" width="4" height="4"/><rect x="6" y="6" width="4" height="4"/><rect x="12" y="6" width="4" height="4"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Products grouped by subcategory --}}
                    @forelse($category->subcategories as $subcategory)
                        @php $products = $subcategory->products; @endphp
                        @if($products->count())

                        <div class="mt-4 mb-2">
                            <h3 style="font-size:1.25rem; font-weight:700; border-left:4px solid #cc9966; padding-left:10px;">
                                <a href="{{ route('subcategory.show', $subcategory->slug) }}" style="color:inherit;">
                                    {{ $subcategory->name }}
                                </a>
                                <small class="text-muted ml-2" style="font-size:.8rem; font-weight:400;">{{ $products->count() }} items</small>
                            </h3>
                        </div>

                        <div class="products mb-2">
                            <div class="row justify-content-start">
                                @foreach($products->take(3) as $product)
                                <div class="col-6 col-md-4 col-lg-4">
                                    <div class="product product-7 text-center">
                                        <figure class="product-media">
                                            @if($product->stock == 0)
                                                <span class="product-label label-out">Out of Stock</span>
                                            @elseif($loop->first)
                                                <span class="product-label label-new">New</span>
                                            @endif

                                            <a href="{{ route('product.show', $product->slug) }}">
                                                <img src="{{ $product->image ?? 'assets/images/products/product-4.jpg' }}"
                                                     alt="{{ $product->name }}"
                                                     class="product-image"
                                                     style="height:220px; object-fit:cover; width:100%;">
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
                                                <a href="{{ route('subcategory.show', $subcategory->slug) }}">{{ $subcategory->name }}</a>
                                            </div>
                                            <h3 class="product-title">
                                                <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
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
                                                    <div class="ratings-val" style="width:{{ [40,60,80,100][rand(0,3)] }}%;"></div>
                                                </div>
                                                <span class="ratings-text">( {{ rand(1,25) }} Reviews )</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        @if($products->count() > 3)
                        <div class="text-right mb-4">
                            <a href="{{ route('subcategory.show', $subcategory->slug) }}"
                               class="btn btn-outline-primary-2 btn-sm">
                                View All {{ $subcategory->name }} &nbsp;<i class="icon-long-arrow-right"></i>
                            </a>
                        </div>
                        @endif

                        @endif
                    @empty
                        <div class="alert alert-info mt-4">No products found in this category.</div>
                    @endforelse

                </div>{{-- End col-lg-9 --}}

            </div>{{-- End .row --}}
        </div>{{-- End .container --}}
    </div>{{-- End .page-content --}}

</main>

@endsection
