@extends('layouts.master')

@section('content')
<section class="section py-5 dark-background">
    <div class="container" data-aos="fade-up">

        <div class="section-title text-center mb-5">
            <h2>Categories</h2>
            <p>Browse our product categories</p>
        </div>

        <div class="row gy-4">
            @forelse($categories as $category)
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                    <a href="{{ route('categories.show', $category->id) }}" class="text-decoration-none">
                        <div class="category-card">
                            <div class="category-img-wrap">
                                @if($category->imagepath)
                                    <img src="{{ url($category->imagepath) }}" alt="{{ $category->name }}">
                                @else
                                    <div class="category-no-img">
                                        <i class="bi bi-grid"></i>
                                    </div>
                                @endif
                                <div class="category-overlay">
                                    <span class="category-count">
                                        <i class="bi bi-box-seam"></i> {{ $category->products_count }} Products
                                    </span>
                                </div>
                            </div>
                            <div class="category-body">
                                <h5>{{ $category->name }}</h5>
                                <p>{{ Str::limit($category->description, 60) }}</p>
                                <span class="category-btn">
                                    Shop Now <i class="bi bi-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-grid" style="font-size:3rem; color:#ccc;"></i>
                    <h4 class="mt-3 text-muted">No categories found!</h4>
                </div>
            @endforelse
        </div>

    </div>
</section>


@endsection