@extends('layouts.master')

@section('content')
<section class="section py-5 dark-background">
    <div class="container" data-aos="fade-up">

        <div class="section-title text-center mb-5">
            <h2><i class="bi bi-bag-heart me-2"></i>My Orders</h2>
            <p>Track all your previous orders here.</p>
        </div>

        @if($orders->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-bag-x" style="font-size:4rem; color:#555;"></i>
                <h4 class="mt-3 text-muted">No orders yet!</h4>
                <a href="{{ route('products.index') }}" class="btn btn-danger mt-3">
                    <i class="bi bi-arrow-left"></i> Start Shopping
                </a>
            </div>
        @else
            @foreach($orders as $order)
                <div class="order-card" data-aos="fade-up">

                    {{-- Order Header --}}
                    <div class="order-header">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-receipt" style="font-size:1.3rem; color:#e63946;"></i>
                            <span class="order-id">Order #{{ $order->id }}</span>
                            <span class="order-date">
                                <i class="bi bi-calendar3 me-1"></i>{{ $order->created_at->format('M d, Y') }}
                            </span>
                        </div>
                        <span class="order-badge
                            @if($order->status == 'pending') badge-pending
                            @elseif($order->status == 'processing') badge-processing
                            @elseif($order->status == 'completed') badge-completed
                            @else badge-cancelled @endif">
                            @if($order->status == 'pending') <i class="bi bi-clock me-1"></i>
                            @elseif($order->status == 'processing') <i class="bi bi-gear me-1"></i>
                            @elseif($order->status == 'completed') <i class="bi bi-check-circle me-1"></i>
                            @else <i class="bi bi-x-circle me-1"></i>
                            @endif
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    {{-- Order Items --}}
                    <div class="order-body">
                        <table class="order-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->cart_data as $item)
                                    <tr>
                                        <td class="product-name-cell">{{ $item['product_name'] }}</td>
                                        <td>${{ $item['price'] }}</td>
                                        <td><span class="qty-badge">x{{ $item['quantity'] }}</span></td>
                                        <td class="subtotal-cell">${{ $item['price'] * $item['quantity'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="order-total">
                            <span>Total</span>
                            <span class="total-amount">${{ $order->total }}</span>
                        </div>
                    </div>

                </div>
            @endforeach
        @endif

    </div>
</section>
@endsection