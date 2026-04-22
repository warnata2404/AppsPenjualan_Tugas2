@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')

<h2 class="mb-3">Edit Product</h2>

<form action="/products/{{ $product->id }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" value="{{ $product->name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="price" value="{{ $product->price }}" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" value="{{ $product->stock }}" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="/products" class="btn btn-secondary">Kembali</a>

</form>

@endsection