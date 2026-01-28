@extends('layouts.main')

@section('content')
  <div class="card">
    <h2>All Products</h2>
    <div class="grid" style="margin-top:12px">
      @foreach($products as $product)
        <div class="card">
          @if($product->image)
            <img src="/{{ $product->image }}" alt="{{ $product->name }}">
          @endif
          <div class="product-name">{{ $product->name }}</div>
          <div class="muted">{{ \Illuminate\Support\Str::limit($product->description, 120) }}</div>
          <div style="margin-top:8px">
            <span class="price">${{ number_format($product->price, 2) }}</span>
            <a href="{{ route('products.show', $product) }}" style="float:right" class="button">View</a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection
