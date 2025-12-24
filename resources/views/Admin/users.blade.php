@extends('Admin.common.app')

@section('content')

<h3>Users</h3>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Status</th>
    <th>Action</th>
    
</tr>
</thead>

@foreach($users as $user)
<tr>
<td>{{ $user->name }}</td>
<td>{{ $user->email }}</td>
<td>
    @if($user->is_blocked)
        <span class="badge bg-danger">Blocked</span>
    @else
        <span class="badge bg-success">Active</span>
    @endif
</td>
<td>
<form method="POST" action="{{ route('users.toggle',$user) }}">
@csrf
<button class="btn btn-sm {{ $user->is_blocked ? 'btn-success' : 'btn-danger' }}">
{{ $user->is_blocked ? 'Unblock' : 'Block' }}
</button>
</form>
</td>
</tr>
@endforeach

</table>

@endsection

{{-- @extends('admin.layout')

@section('content')
<h3>All Products</h3>


<form method="GET" class="row g-2 mb-3">

    <input type="text" name="keyword" class="form-control col"
        placeholder="Search name" value="{{ request('keyword') }}">

    <input type="text" name="category" class="form-control col"
        placeholder="Category" value="{{ request('category') }}">

    <select name="size" class="form-control col">
        <option value="">All Sizes</option>
        <option value="S" {{ request('size')=='S'?'selected':'' }}>S</option>
        <option value="M" {{ request('size')=='M'?'selected':'' }}>M</option>
        <option value="L" {{ request('size')=='L'?'selected':'' }}>L</option>
        <option value="XL" {{ request('size')=='XL'?'selected':'' }}>XL</option>
    </select>

    <input type="number" name="min_price" class="form-control col"
        placeholder="Min Price" value="{{ request('min_price') }}">

    <input type="number" name="max_price" class="form-control col"
        placeholder="Max Price" value="{{ request('max_price') }}">

    <button class="btn btn-primary col">Filter</button>
</form>

{{-- PRODUCTS TABLE --}}
{{-- <table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Size</th>
            <th>Price</th>
            <th>Created By</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
    @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name }}</td>
            <td>{{ $product->size }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->user->name }}</td>
            <td>
                <a href="{{ route('products.edit',$product) }}" class="btn btn-sm btn-warning">Edit</a>

                <form method="POST" action="{{ route('products.destroy',$product) }}" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

{{-- PAGINATION --}}
{{-- {{ $products->links() }}

@endsection --}} 