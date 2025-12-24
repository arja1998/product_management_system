@extends('Admin.common.app')

@section('content')

<h3 class="mb-3">Products</h3>

{{-- FILTERS --}}
<form method="GET" class="row g-2 mb-4">
    <div class="col">
        <input name="keyword" class="form-control" placeholder="Search name"
            value="{{ request('keyword') }}">
    </div>

    <div class="col">
        <input name="category" class="form-control" placeholder="Category"
            value="{{ request('category') }}">
    </div>

    <div class="col">
        <select name="size" class="form-control">
            <option value="">All Sizes</option>
            @foreach(\App\Models\Size::all() as $size)
                <option value="{{ $size->name }}"
                    {{ request('size') == $size->name ? 'selected' : '' }}>
                    {{ $size->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col">
        <input type="number" name="min_price" class="form-control" placeholder="Min"
            value="{{ request('min_price') }}">
    </div>

    <div class="col">
        <input type="number" name="max_price" class="form-control" placeholder="Max"
            value="{{ request('max_price') }}">
    </div>

    <div class="col">
        <button class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<a href="{{ route('products.create') }}" class="btn btn-success mb-3">+ Add Product</a>

<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
        <th>Name</th>
        <th>Category</th>
        <th>Sizes</th>
        <th>Price</th>
        <th>Owner</th>
        <th>Actions</th>
        <th>Status</th>
    </tr>
</thead>


    <tbody>
@foreach($products as $product)
<tr>
    <td>{{ $product->name }}</td>

    <td>{{ $product->category->name }}</td>

    <td>
        @foreach($product->sizes as $size)
            <span class="badge ">{{ $size->name }}</span>
        @endforeach
    </td>

    <td>${{ $product->price }}</td>

    <td>{{ $product->user->name }}</td>

    {{-- ACTIONS --}}
    <td>
        @can('update', $product)
            <a href="{{ route('products.edit', $product) }}"
               class="btn btn-warning btn-sm mb-1">Edit</a>
        @endcan

        @can('delete', $product)
            {{-- Soft Delete / Restore --}}
            <form method="POST"
                  action="{{ route('products.destroy', $product) }}"
                  style="display:inline;">
                @csrf
                @method('DELETE')

                <button
                    class="btn btn-sm {{ $product->trashed() ? 'btn-success' : 'btn-danger' }}"
                    onclick="return confirm('Are you sure?')">
                    {{ $product->trashed() ? 'Restore' : 'Delete' }}
                </button>
            </form>
        @endcan
    </td>

    {{-- STATUS --}}
    <td>
        @if($product->trashed())
            <span class="badge bg-danger">Deleted</span>
        @elseif(!$product->is_active)
            <span class="badge bg-warning">Inactive</span>
        @else
            <span class="badge bg-success">Active</span>
        @endif

        {{-- Activate / Deactivate --}}
        @if(!$product->trashed())
            <form method="POST"
                  action="{{ route('products.status', $product) }}"
                  class="mt-1">
                @csrf
                @method('PATCH')

                <button
                    class="btn btn-sm {{ $product->is_active ? 'btn-warning' : 'btn-success' }}">
                    {{ $product->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
        @endif
    </td>
</tr>
@endforeach
</tbody>

</table>

{{ $products->links() }}

@endsection
