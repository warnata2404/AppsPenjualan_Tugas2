@extends('layouts.app')

@section('title', 'Tambah Product')

@section('content')

<h2 class="mb-3">Tambah Product</h2>

<form action="/products" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" placeholder="Masukkan nama produk">
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="price" class="form-control" placeholder="Masukkan harga">
    </div>

    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control" placeholder="Masukkan stock">
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="/products" class="btn btn-secondary">Kembali</a>

</form>

@endsection