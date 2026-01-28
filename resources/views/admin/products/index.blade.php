@extends('layouts.main')

@section('content')
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <h2>Admin — Products</h2>
      <a class="button" href="{{ route('admin.products.create') }}">Add Product</a>
    </div>

    <div style="margin-top:12px">
      <table style="width:100%;border-collapse:collapse">
        <thead>
          <tr class="muted">
            <th style="text-align:left;padding:8px">Name</th>
            <th style="text-align:left;padding:8px">Price</th>
            <th style="text-align:left;padding:8px">Image</th>
            <th style="text-align:right;padding:8px">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($products as $product)
            <tr>
              <td style="padding:8px">{{ $product->name }}</td>
              <td style="padding:8px">${{ number_format($product->price,2) }}</td>
              <td style="padding:8px">@if($product->image)<img src="/{{ $product->image }}" alt="" style="height:48px;border-radius:6px">@endif</td>
              <td style="padding:8px;text-align:right">
                <a class="button" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete this product?')">
                  @csrf
                  @method('DELETE')
                  <button class="button danger" type="submit" style="margin-left:8px">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
