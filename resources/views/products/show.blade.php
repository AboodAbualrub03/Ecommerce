@extends('layouts.master')

@section('content')
    <section class="section dark-background py-5">
        <div class="container" data-aos="fade-up">

            <div class="row g-5 align-items-center">

                {{-- Product Image --}}
                <div class="col-lg-6">
                    <img src="{{ url($product->imagepath) }}" class="img-fluid rounded shadow" alt="{{ $product->name }}"
                        style="width:100%; object-fit:cover; max-height:450px;">
                </div>

                {{-- Product Details --}}
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-3" style="color:#fff;">{{ $product->name }}</h2>
                    <h3 style="color:#e63946;" class="mb-4">${{ $product->price }}</h3>
                    <p style="color:#aaa;" class="mb-4">{{ $product->description }}</p>

                    {{-- Average Rating --}}
                    @php
                        $avg = $product->reviews->avg('rating');
                        $count = $product->reviews->count();
                    @endphp
                    <div class="mb-4">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= round($avg) ? 'bi-star-fill' : 'bi-star' }}"
                                style="color:#f5a623; font-size:1.3rem;"></i>
                        @endfor
                        <span style="color:#888;" class="ms-2">({{ $count }} reviews)</span>
                    </div>

                    <div class="d-flex gap-3">
                        @if ($product->quantity > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-lg">
                                    <i class="bi bi-cart-plus"></i> Add to Cart
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="bi bi-x-circle"></i> Out of Stock
                            </button>
                        @endif
                        <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

            </div>

            {{-- Reviews Section --}}
            <div class="row mt-5">
                <div class="col-lg-8">

                    <h4 class="fw-bold mb-4" style="color:#fff;">Customer Reviews</h4>

                    {{-- Add Review Form --}}
                    @auth
                        @if (!$product->reviews->where('user_id', Auth::id())->count())
                            <div class="review-form-card">
                                <h6><i class="bi bi-pencil-square me-2"></i>Write a Review</h6>
                                <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label">Rating</label>
                                        <div class="star-rating">
                                            @for ($i = 5; $i >= 1; $i--)
                                                <input type="radio" name="rating" id="star{{ $i }}"
                                                    value="{{ $i }}">
                                                <label for="star{{ $i }}"><i class="bi bi-star-fill"></i></label>
                                            @endfor
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Comment</label>
                                        <textarea name="comment" class="form-control" rows="3" placeholder="Share your experience..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-danger px-4">
                                        <i class="bi bi-send"></i> Submit Review
                                    </button>
                                </form>
                            </div>
                        @endif
                    @else
                        <div class="review-form-card text-center">
                            <i class="bi bi-lock" style="font-size:2rem; color:#e63946;"></i>
                            <p class="mt-2 mb-0" style="color:#aaa;">
                                <a href="{{ route('login') }}" class="text-danger">Login</a> to write a review.
                            </p>
                        </div>
                    @endauth

                    {{-- Reviews List --}}
                    @forelse($product->reviews as $review)
                        <div class="review-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="review-username">{{ $review->user->name }}</span>
                                    <span class="ms-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"
                                                style="color:#f5a623; font-size:13px;"></i>
                                        @endfor
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="review-date">{{ $review->created_at->diffForHumans() }}</span>
                                    @auth
                                        @if (Auth::id() === $review->user_id)
                                            <form action="{{ route('reviews.destroy', $review->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Delete review?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                            <p class="review-comment">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="bi bi-chat-square" style="font-size:2.5rem; color:#333;"></i>
                            <p class="mt-2" style="color:#888;">No reviews yet. Be the first!</p>
                        </div>
                    @endforelse

                </div>
            </div>

        </div>
    </section>
@endsection