@extends('layouts.main')

@section('content')
  <div class="card">
    <div style="display:flex;gap:16px;align-items:flex-start">
      <div style="flex:1;max-width:420px">
        @if($product->image)
          <img src="/{{ $product->image }}" alt="{{ $product->name }}">
        @endif
      </div>
      <div style="flex:2">
        <h2>{{ $product->name }}</h2>
        <div class="muted">${{ number_format($product->price,2) }}</div>
        <p style="margin-top:12px">{{ $product->description }}</p>
        <a href="{{ route('products.index') }}" class="button" style="margin-top:12px;display:inline-block">Back</a>
      </div>
    </div>
  </div>
@endsection
