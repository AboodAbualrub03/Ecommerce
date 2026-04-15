@extends('layouts.master')

@section('content')
    {{-- ===== Categories Section ===== --}}
    <section id="featured-services" class="featured-services section dark-background">
        <div class="container">
            <div class="section-title text-center mb-2" data-aos="fade-up">
                <h2>Our Categories</h2>
                <p>Browse through our wide selection of electronics and find exactly what you're looking for.</p>
            </div>
            <div class="row gy-4" data-aos="fade-up" data-aos-delay="100">
                @foreach ($categories as $item)
                    <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="200">
                        <div class="service-item position-relative">
                            <div class="img">
                                <img src="{{ url($item->imagepath) }}" class="img-fluid custom-category-img"
                                    alt="{{ $item->name }}">
                            </div>
                            <div class="details">
                                <h3>
                                    <a href="{{ route('products.index', $item->id) }}" class="stretched-link">
                                        {{ $item->name }}
                                    </a>
                                </h3>
                                <p>{{ $item->description }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== Featured Products Section ===== --}}
    <section class="section dark-background">
        <div class="container">
            <div class="section-title text-center" data-aos="fade-up">
                <h2>Featured Products</h2>
                <p>Check out our latest and most popular products.</p>
            </div>
            <div class="row gy-4" data-aos="fade-up" data-aos-delay="100">
                @foreach ($products->take(8) as $product)
                    <div class="col-lg-3 col-md-4 col-sm-6" data-aos="zoom-in" data-aos-delay="150">
                        <div class="product-card">
                            <div class="product-img-wrap">
                                <img src="{{ url($product->imagepath) }}" alt="{{ $product->name }}">
                                @if ($product->quantity <= 0)
                                    <span class="product-badge">Out of Stock</span>
                                @endif
                            </div>
                            <div class="product-body">
                                <h5 class="product-name">{{ $product->name }}</h5>
                                <p class="product-desc">{{ Str::limit($product->description, 60) }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="product-price">${{ number_format($product->price, 2) }}</span>
                                    <a href="{{ route('products.show', $product->id) }}"
                                        class="btn btn-sm btn-outline-danger">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="{{ route('products.index') }}" class="btn btn-danger px-5 py-2">
                    View All Products <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
