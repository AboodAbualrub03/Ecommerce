@extends('layouts.master')

@section('content')
<section id="featured-services" class="featured-services section dark-background">
    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="section-title text-center mb-5">
            <h2>Our Products</h2>
            <p>Discover our wide range of high-quality products carefully selected just for you.</p>
        </div>

        {{-- Search + Filter --}}
        <form action="{{ route('products.index') }}" method="GET" class="mb-5">
            <div class="row g-3 justify-content-center">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control product-search"
                           placeholder=" Search products..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="category" class="form-select product-search">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
                @if(request('search') || request('category'))
                    <div class="col-md-2">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x"></i> Clear
                        </a>
                    </div>
                @endif
            </div>
        </form>

        <div class="row gy-4">
            @forelse ($products as $item)
                <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="product-card">
                        <div class="product-img-wrap">
                            <img src="{{ url($item->imagepath) }}" alt="{{ $item->name }}">
                            @if($item->quantity <= 0)
                                <div class="product-badge">Out of Stock</div>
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
                    <i class="bi bi-search" style="font-size:3rem; color:#ccc;"></i>
                    <h4 class="mt-3 text-muted">No products found!</h4>
                    <a href="{{ route('products.index') }}" class="btn btn-danger mt-2">View All</a>
                </div>
            @endforelse
        </div>

    </div>
</section>
@endsection