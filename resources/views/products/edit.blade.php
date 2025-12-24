@extends('layouts.app')

@section('content')

<h3>Edit Product</h3>

<form method="POST" action="{{ route('products.update',$product) }}">
@csrf @method('PUT')

<input name="name" class="form-control mb-2" value="{{ $product->name }}">
<textarea name="description" class="form-control mb-2">{{ $product->description }}</textarea>
<input type="number" name="price" class="form-control mb-2" value="{{ $product->price }}">

<select name="category_id" class="form-control mb-3">
@foreach($categories as $category)
<option value="{{ $category->id }}"
 {{ $product->category_id == $category->id ? 'selected' : '' }}>
 {{ $category->name }}
</option>
@endforeach
</select>

<label>Sizes</label><br>
@foreach($sizes as $size)
<input type="checkbox" name="sizes[]" value="{{ $size->id }}"
 {{ $product->sizes->contains($size->id) ? 'checked' : '' }}>
 {{ $size->name }}
@endforeach

<br><br>
<button class="btn btn-primary">Update</button>

</form>

@endsection
