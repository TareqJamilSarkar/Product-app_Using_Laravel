@extends('layouts.main')

@section('content')
  <div class="card">
    <h2>Add Product</h2>
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" style="margin-top:12px">
      @csrf
      <label>Name
        <input name="name" value="{{ old('name') }}">
      </label>
      <label style="margin-top:8px">Description
        <textarea name="description">{{ old('description') }}</textarea>
      </label>
      <label style="margin-top:8px">Price
        <input name="price" value="{{ old('price') }}">
      </label>
      <label style="margin-top:8px">Image
        <input type="file" name="image">
      </label>
      <div style="margin-top:12px">
        <button class="button" type="submit">Save</button>
        <a href="{{ route('admin.products.index') }}" class="button" style="background:#94a3b8;margin-left:8px">Cancel</a>
      </div>
    </form>
  </div>
@endsection
