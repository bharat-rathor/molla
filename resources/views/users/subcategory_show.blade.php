@extends('users.layout')

@section('content')

<main class="main">

    {{-- Page Header uses subcategory image --}}
    <div class="page-header text-center"
         style="background-image: url('{{ $subcategory->image ?? 'assets/images/page-header-bg.jpg' }}'); background-size:cover; background-position:center;">
        <div class="container" style="background:rgba(0,0,0,0.5); padding:30px; border-radius:4px;">
            <h1 class="page-title" style="color:#fff;">
                {{ $subcategory->name }}
                <span style="display:block; font-size:.85rem; font-weight:400; opacity:.8;">
                    {{ $subcategory->category->name }} &rsaquo; {{ $subcategory->name }}
                </span>
            </h1>
        </div>
    </div>

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="breadcrumb-nav mb-2">
        <div class="container">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="/category">Shop</a></li>
                <li class="breadcrumb-item">
                    <a href="{{ route('category.show', $subcategory->category->slug) }}">{{ $subcategory->category->name }}</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ $subcategory->name }}</li>
            </ol>
        </div>
    </nav>

    <div class="page-content">
        <div class="container">
            <div class="row">

                {{-- ===== SIDEBAR ===== --}}
                <aside class="col-lg-3 order-lg-first">
                    <div class="sidebar sidebar-shop">

                        <div class="widget widget-clean">
                            <label>Filters:</label>
                            <a href="#" class="sidebar-filter-clear">Clean All</a>
                        </div>

                        {{-- All Categories --}}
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
                                                    {{ $cat->id == $subcategory->category_id ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="cat-{{ $cat->id }}">
                                                    <a href="{{ route('category.show', $cat->slug) }}"
                                                       style="{{ $cat->id == $subcategory->category_id ? 'font-weight:700; color:#cc9966;' : '' }}">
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

                        {{-- Sibling Subcategories --}}
                        <div class="widget widget-collapsible">
                            <h3 class="widget-title">
                                <a data-toggle="collapse" href="#widget-subs" role="button" aria-expanded="true">
                                    {{ $subcategory->category->name }}
                                </a>
                            </h3>
                            <div class="collapse show" id="widget-subs">
                                <div class="widget-body">
                                    <div class="filter-items filter-items-count">
                                        @foreach($subcategory->category->subcategories->where('is_active', true) as $sib)
                                        <div class="filter-item">
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input" id="sib-{{ $sib->id }}"
                                                    {{ $sib->id == $subcategory->id ? 'checked' : '' }}>
                                                <label class="custom-control-label" for="sib-{{ $sib->id }}">
                                                    <a href="{{ route('subcategory.show', $sib->slug) }}"
                                                       style="{{ $sib->id == $subcategory->id ? 'font-weight:700; color:#cc9966;' : '' }}">
                                                        {{ $sib->name }}
                                                    </a>
                                                </label>
                                            </div>
                                            <span class="item-count">{{ $sib->products->where('is_active', true)->count() }}</span>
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
                                        <a href="#" style="background:#333;"><span class="sr-only">Black</span></a>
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
                </aside>

                {{-- ===== PRODUCTS GRID ===== --}}
                <div class="col-lg-9">

                    {{-- Toolbox --}}
                    @php $products = $subcategory->products; @endphp
                    <div class="toolbox">
                        <div class="toolbox-left">
                            <div class="toolbox-info">
                                Showing <span>{{ $products->count() }}</span> Products in
                                <strong>{{ $subcategory->name }}</strong>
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
                                        <option value="price-low">Price: Low to High</option>
                                        <option value="price-high">Price: High to Low</option>
                                    </select>
                                </div>
                            </div>
                            <div class="toolbox-layout">
                                <a href="#" class="btn-layout">
                                    <svg width="16" height="10"><rect x="0" y="0" width="4" height="4"/><rect x="6" y="0" width="10" height="4"/><rect x="0" y="6" width="4" height="4"/><rect x="6" y="6" width="10" height="4"/></svg>
                                </a>
                                <a href="#" class="btn-layout active">
                                    <svg width="16" height="10"><rect x="0" y="0" width="4" height="4"/><rect x="6" y="0" width="4" height="4"/><rect x="12" y="0" width="4" height="4"/><rect x="0" y="6" width="4" height="4"/><rect x="6" y="6" width="4" height="4"/><rect x="12" y="6" width="4" height="4"/></svg>
                                </a>
                                <a href="#" class="btn-layout">
                                    <svg width="22" height="10"><rect x="0" y="0" width="4" height="4"/><rect x="6" y="0" width="4" height="4"/><rect x="12" y="0" width="4" height="4"/><rect x="18" y="0" width="4" height="4"/><rect x="0" y="6" width="4" height="4"/><rect x="6" y="6" width="4" height="4"/><rect x="12" y="6" width="4" height="4"/><rect x="18" y="6" width="4" height="4"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Product Cards --}}
                    @if($products->count())
                    <div class="products mb-3">
                        <div class="row justify-content-start">
                            @foreach($products as $product)
                            <div class="col-6 col-md-4 col-lg-4">
                                <div class="product product-7 text-center">
                                    <figure class="product-media">
                                        @if($product->stock == 0)
                                            <span class="product-label label-out">Out of Stock</span>
                                        @elseif($loop->index == 0)
                                            <span class="product-label label-top">Top</span>
                                        @elseif($loop->index < 2)
                                            <span class="product-label label-new">New</span>
                                        @endif

                                        <a href="{{ route('product.show', $product->slug) }}">
                                            <img src="{{ $product->image ?? 'assets/images/products/product-4.jpg' }}"
                                                 alt="{{ $product->name }}"
                                                 class="product-image"
                                                 style="height:250px; object-fit:cover; width:100%;">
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
                                            <a href="{{ route('category.show', $subcategory->category->slug) }}">{{ $subcategory->category->name }}</a>
                                            &rsaquo;
                                            <a href="{{ route('subcategory.show', $subcategory->slug) }}">{{ $subcategory->name }}</a>
                                        </div>
                                        <h3 class="product-title"><a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a></h3>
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
                                            <span class="ratings-text">( {{ rand(1,30) }} Reviews )</span>
                                        </div>
                                        <div style="font-size:.78rem; margin-top:4px; color:{{ $product->stock > 0 ? '#28a745' : '#dc3545' }}; font-weight:600;">
                                            {{ $product->stock > 0 ? '✓ In Stock (' . $product->stock . ' left)' : '✗ Out of Stock' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Pagination --}}
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled">
                                <a class="page-link page-link-prev" href="#" aria-label="Previous" tabindex="-1">
                                    <span aria-hidden="true"><i class="icon-long-arrow-left"></i></span>Prev
                                </a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item">
                                <a class="page-link page-link-next" href="#" aria-label="Next">
                                    Next <span aria-hidden="true"><i class="icon-long-arrow-right"></i></span>
                                </a>
                            </li>
                        </ul>
                    </nav>

                    @else
                    <div class="alert alert-info mt-4">
                        <strong>No products yet</strong> in {{ $subcategory->name }}.
                        <a href="{{ route('category.show', $subcategory->category->slug) }}" class="alert-link">
                            Back to {{ $subcategory->category->name }}
                        </a>
                    </div>
                    @endif

                </div>{{-- End col-lg-9 --}}

            </div>{{-- End row --}}
        </div>{{-- End container --}}
    </div>{{-- End page-content --}}

</main>

@endsection
