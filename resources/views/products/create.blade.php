@extends('layouts.app')

@section('content')

<h3>Add Product</h3>

<form method="POST" action="{{ route('products.store') }}">
@csrf

<div class="mb-3">
    <input name="name" class="form-control" placeholder="Product name">
</div>

<div class="mb-3">
    <textarea name="description" class="form-control" placeholder="Description"></textarea>
</div>

<div class="mb-3">
    <input type="number" name="price" class="form-control" placeholder="Price">
</div>

<div class="mb-3">
    <select name="category_id" class="form-control">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->name }}</option>
        @endforeach
    </select>
</div>

<label>Sizes</label>
<div class="mb-3">
@foreach($sizes as $size)
    <label class="me-3">
        <input type="checkbox" name="sizes[]" value="{{ $size->id }}">
        {{ $size->name }}
    </label>
@endforeach
</div>

<button class="btn btn-primary">Save</button>

</form>

@endsection
