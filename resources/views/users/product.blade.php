@extends('users.layout')

@section('content')

<main class="main">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="breadcrumb-nav border-0 mb-0">
        <div class="container d-flex align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item"><a href="/category">Shop</a></li>
                @if(isset($product->subcategory->category))
                    <li class="breadcrumb-item">
                        <a href="{{ route('category.show', $product->subcategory->category->slug) }}">
                            {{ $product->subcategory->category->name }}
                        </a>
                    </li>
                @endif
                @if(isset($product->subcategory))
                    <li class="breadcrumb-item">
                        <a href="{{ route('subcategory.show', $product->subcategory->slug) }}">
                            {{ $product->subcategory->name }}
                        </a>
                    </li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>

            <nav class="product-pager ml-auto" aria-label="Product">
                <a class="product-pager-link product-pager-prev" href="#" aria-label="Previous" tabindex="-1">
                    <i class="icon-angle-left"></i>
                    <span>Prev</span>
                </a>
                <a class="product-pager-link product-pager-next" href="#" aria-label="Next" tabindex="-1">
                    <span>Next</span>
                    <i class="icon-angle-right"></i>
                </a>
            </nav>
        </div>
    </nav>

    <div class="page-content">
        <div class="container">
            <div class="product-details-top">
                <div class="row">
                    {{-- ===== PRODUCT IMAGES ===== --}}
                    <div class="col-md-6">
                        <div class="product-gallery product-gallery-vertical">
                            <div class="row">
                                <figure class="product-main-image">
                                    <img id="product-zoom" 
                                         src="{{ $product->image ?? asset('assets/images/products/single/1.jpg') }}" 
                                         data-zoom-image="{{ $product->image ?? asset('assets/images/products/single/1-big.jpg') }}" 
                                         alt="{{ $product->name }}"
                                         style="width: 100%; height: 450px; object-fit: cover;">

                                    <a href="#" id="btn-product-gallery" class="btn-product-gallery">
                                        <i class="icon-arrows"></i>
                                    </a>
                                </figure>

                                <div id="product-zoom-gallery" class="product-image-gallery">
                                    <a class="product-gallery-item active" href="#" 
                                       data-image="{{ $product->image ?? asset('assets/images/products/single/1.jpg') }}" 
                                       data-zoom-image="{{ $product->image ?? asset('assets/images/products/single/1-big.jpg') }}">
                                        <img src="{{ $product->image ?? asset('assets/images/products/single/1-small.jpg') }}" 
                                             alt="product main" 
                                             style="height: 100px; object-fit: cover;">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===== PRODUCT DETAILS ===== --}}
                    <div class="col-md-6">
                        <div class="product-details">
                            <h1 class="product-title">{{ $product->name }}</h1>

                            <div class="ratings-container">
                                <div class="ratings">
                                    <div class="ratings-val" style="width: {{ [60, 80, 100][rand(0, 2)] }}%;"></div>
                                </div>
                                <span class="ratings-text">( {{ rand(5, 50) }} Reviews )</span>
                            </div>

                            <div class="product-price">
                                ₹{{ number_format($product->price, 2) }}
                            </div>

                            <div class="product-content">
                                <p>{{ $product->description ?? 'No detailed description available for this product at the moment. High quality build and premium aesthetics guaranteed.' }}</p>
                            </div>

                            {{-- Availability --}}
                            <div class="details-filter-row details-row-size">
                                <label>Availability:</label>
                                <span style="font-weight: 600; color: {{ $product->stock > 0 ? '#28a745' : '#dc3545' }}; font-size: 0.95rem;">
                                    {{ $product->stock > 0 ? '✓ In Stock (' . $product->stock . ' units left)' : '✗ Out of Stock' }}
                                </span>
                            </div>

                            {{-- Colors (static mock) --}}
                            <div class="details-filter-row details-row-size">
                                <label>Color:</label>
                                <div class="product-nav product-nav-thumbs">
                                    <a href="#" class="active" style="border: 2px solid #cc9966; padding: 2px;">
                                        <img src="{{ $product->image }}" alt="color map" style="width: 40px; height: 40px; object-fit: cover;">
                                    </a>
                                </div>
                            </div>

                            <div class="details-filter-row details-row-size">
                                <label for="qty">Qty:</label>
                                <div class="product-details-quantity">
                                    <input type="number" id="qty" class="form-control" value="1" min="1" max="{{ max($product->stock, 1) }}" step="1" data-decimals="0" required>
                                </div>
                            </div>

                            <div class="product-details-action">
                                @if($product->stock > 0)
                                    <a href="#" class="btn-product btn-cart"><span>add to cart</span></a>
                                @else
                                    <button class="btn btn-product btn-cart" disabled style="opacity: 0.5; cursor: not-allowed;">
                                        <span>out of stock</span>
                                    </button>
                                @endif

                                <div class="details-action-wrapper">
                                    <a href="#" class="btn-product btn-wishlist" title="Wishlist"><span>Add to Wishlist</span></a>
                                    <a href="#" class="btn-product btn-compare" title="Compare"><span>Add to Compare</span></a>
                                </div>
                            </div>

                            <div class="product-details-footer">
                                <div class="product-cat">
                                    <span>Category:</span>
                                    @if(isset($product->subcategory->category))
                                        <a href="{{ route('category.show', $product->subcategory->category->slug) }}">
                                            {{ $product->subcategory->category->name }}
                                        </a>,
                                    @endif
                                    @if(isset($product->subcategory))
                                        <a href="{{ route('subcategory.show', $product->subcategory->slug) }}">
                                            {{ $product->subcategory->name }}
                                        </a>
                                    @endif
                                </div>

                                <div class="social-icons social-icons-sm">
                                    <span class="social-label">Share:</span>
                                    <a href="#" class="social-icon" title="Facebook" target="_blank"><i class="icon-facebook-f"></i></a>
                                    <a href="#" class="social-icon" title="Twitter" target="_blank"><i class="icon-twitter"></i></a>
                                    <a href="#" class="social-icon" title="Instagram" target="_blank"><i class="icon-instagram"></i></a>
                                    <a href="#" class="social-icon" title="Pinterest" target="_blank"><i class="icon-pinterest"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== DETAILS TABS ===== --}}
            <div class="product-details-tab">
                <ul class="nav nav-pills justify-content-center" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="product-desc-link" data-toggle="tab" href="#product-desc-tab" role="tab" aria-controls="product-desc-tab" aria-selected="true">Description</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="product-info-link" data-toggle="tab" href="#product-info-tab" role="tab" aria-controls="product-info-tab" aria-selected="false">Additional information</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="product-shipping-link" data-toggle="tab" href="#product-shipping-tab" role="tab" aria-controls="product-shipping-tab" aria-selected="false">Shipping & Returns</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="product-desc-tab" role="tabpanel" aria-labelledby="product-desc-link">
                        <div class="product-desc-content">
                            <h3>Product Description</h3>
                            <p>{{ $product->description ?? 'No description has been provided for this item yet. Please contact support or check back soon for additional details.' }}</p>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="product-info-tab" role="tabpanel" aria-labelledby="product-info-link">
                        <div class="product-desc-content">
                            <h3>Specifications & Info</h3>
                            <p>Here are the generic specifications for items inside the <strong>{{ $product->subcategory->name }}</strong> category. All items are rigorously checked for authenticity and quality.</p>
                            <ul>
                                <li>100% Genuine product sourced directly from verified manufacturer.</li>
                                <li>Eligible for returns within 30 days of purchase.</li>
                                <li>Includes standard 1-year brand warranty.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="product-shipping-tab" role="tabpanel" aria-labelledby="product-shipping-link">
                        <div class="product-desc-content">
                            <h3>Delivery & Returns</h3>
                            <p>We deliver to over 100 countries around the world. For full details of the delivery options we offer, please view our shipping policies. We hope you will love every purchase, but if you ever need to return an item, you can do so within a month of receipt.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== RELATED PRODUCTS ===== --}}
            @if(isset($relatedProducts) && $relatedProducts->count())
                <h2 class="title text-center mb-4">You May Also Like</h2>
                <div class="products mb-3">
                    <div class="row justify-content-center">
                        @foreach($relatedProducts as $rel)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="product product-7 text-center">
                                    <figure class="product-media">
                                        @if($rel->stock == 0)
                                            <span class="product-label label-out">Out of Stock</span>
                                        @endif
                                        <a href="{{ route('product.show', $rel->slug) }}">
                                            <img src="{{ $rel->image }}" 
                                                 alt="{{ $rel->name }}" 
                                                 class="product-image"
                                                 style="height: 220px; object-fit: cover; width: 100%;">
                                        </a>
                                        <div class="product-action-vertical">
                                            <a href="#" class="btn-product-icon btn-wishlist"><span>add to wishlist</span></a>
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
                                            <a href="{{ route('product.show', $rel->slug) }}">{{ $rel->name }}</a>
                                        </h3>
                                        <div class="product-price">
                                            ₹{{ number_format($rel->price, 2) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</main>

@endsection