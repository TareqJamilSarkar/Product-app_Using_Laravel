@extends('layouts.main')

@section('content')
  <div class="card">
    <h2>Edit Product</h2>
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" style="margin-top:12px">
      @csrf
      @method('PUT')
      <label>Name
        <input name="name" value="{{ old('name', $product->name) }}">
      </label>
      <label style="margin-top:8px">Description
        <textarea name="description">{{ old('description', $product->description) }}</textarea>
      </label>
      <label style="margin-top:8px">Price
        <input name="price" value="{{ old('price', $product->price) }}">
      </label>
      <label style="margin-top:8px">Image
        <input type="file" name="image">
      </label>
      @if($product->image)
        <div style="margin-top:8px"><img src="/{{ $product->image }}" style="height:80px;border-radius:8px"></div>
      @endif
      <div style="margin-top:12px">
        <button class="button" type="submit">Update</button>
        <a href="{{ route('admin.products.index') }}" class="button" style="background:#94a3b8;margin-left:8px">Cancel</a>
      </div>
    </form>
  </div>
@endsection
