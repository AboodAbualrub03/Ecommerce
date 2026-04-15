@extends('layouts.master')

@section('content')
<section class="section py-5 dark-background">
    <div class="container" data-aos="fade-up">

        <div class="section-title text-center mb-5">
            <h2><i class="bi bi-cart3 me-2"></i>My Cart</h2>
            <p>Review your selected items before checkout.</p>
        </div>

        @if($cartItems->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-cart-x" style="font-size:4rem; color:#555;"></i>
                <h4 class="mt-3 text-muted">Your cart is empty!</h4>
                <a href="{{ route('products.index') }}" class="btn btn-danger mt-3">
                    <i class="bi bi-arrow-left"></i> Continue Shopping
                </a>
            </div>
        @else
            <div class="row g-4">

                {{-- Cart Items --}}
                <div class="col-lg-8">
                    @foreach($cartItems as $item)
                        <div class="cart-item" data-aos="fade-up">
                            <img src="{{ url($item->product->imagepath) }}" alt="{{ $item->product->name }}">
                            <div class="cart-item-info">
                                <h5>{{ $item->product->name }}</h5>
                                <p>{{ Str::limit($item->product->description, 60) }}</p>
                                <span class="cart-item-price">${{ $item->product->price }}</span>
                            </div>
                            <div class="cart-item-qty">x{{ $item->quantity }}</div>
                            <form action="{{ route('cart.remove', $item->product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cart-remove-btn"
                                        onclick="return confirm('Remove this item?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <div class="col-lg-4">
                    <div class="cart-summary sticky-top" style="top:100px;">
                        <h5 class="cart-summary-title">Order Summary</h5>

                        @php $total = $cartItems->sum(fn($i) => $i->product->price * $i->quantity); @endphp

                        <ul class="list-unstyled mb-3">
                            @foreach($cartItems as $item)
                                <li class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">{{ $item->product->name }} x{{ $item->quantity }}</span>
                                    <span class="text-muted small">${{ $item->product->price * $item->quantity }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <hr style="border-color:#2a2a2a;">

                        <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                            <span style="color:#fff;">Total</span>
                            <span class="cart-total">${{ $total }}</span>
                        </div>

                        <form action="{{ route('checkout.store') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100 mb-2">
                                <i class="bi bi-credit-card"></i> Checkout
                            </button>
                        </form>

                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>

            </div>
        @endif

    </div>
</section>
@endsection