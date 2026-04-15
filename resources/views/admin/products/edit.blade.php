@extends('adminlte::page')

@section('title', 'Edit Product')

@section('content_header')
    <h1>Edit Product</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3" required>{{ $product->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Price</label>
                    <input type="number" name="price" class="form-control" value="{{ $product->price }}" step="0.01"
                        required>
                </div>
                <div class="mb-3">
                    <label>Quantity (Stock)</label>
                    <input type="number" name="quantity" class="form-control" value="{{ $product->quantity }}"
                        min="0" required>
                </div>
                <div class="mb-3">
                    <label>Current Image</label><br>
                    <img src="{{ url($product->imagepath) }}" width="100" style="border-radius:8px;" class="mb-2"><br>
                    <label>Change Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@stop
