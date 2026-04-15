@extends('layouts.master')

@section('content')
<section class="section py-5 dark-background">
    <div class="container" data-aos="fade-up">

        <div class="section-title text-center mb-5">
            <h2>{{ $category->name }}</h2>
            <p>{{ $category->description }}</p>
        </div>

        <div class="row gy-4">
            @forelse($products as $item)
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <img src="{{ url($item->imagepath) }}" alt="{{ $item->name }}">
                            @if($item->quantity <= 0)
                                <span class="product-badge">Out of Stock</span>
                            @endif
                        </div>
                        <div class="product-body">
                            <h5 class="product-name">{{ $item->name }}</h5>
                            <p class="product-desc">{{ Str::limit($item->description, 70) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="product-price">${{ $item->price }}</span>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('products.show', $item->id) }}" class="btn btn-outline-light btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($item->quantity > 0)
                                        <form action="{{ route('cart.add', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-cart-plus"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary btn-sm" disabled>
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-box" style="font-size:3rem; color:#888;"></i>
                    <h4 class="mt-3" style="color:#aaa;">No products in this category!</h4>
                    <a href="{{ route('products.index') }}" class="btn btn-danger mt-2">View All Products</a>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('categories.index') }}" class="btn btn-outline-light">
                <i class="bi bi-arrow-left"></i> Back to Categories
            </a>
        </div>

    </div>
</section>
@endsection