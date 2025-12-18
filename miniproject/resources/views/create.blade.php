@extends('layouts.main')

@section('title', 'Tambah Produk')

@section('content')
<h2>Tambah Produk</h2>
<form action="/store" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" rows="3" required></textarea>
    </div>

    <div class="form-group">
        <label>Harga</label>
        <input type="number" name="price" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Stok</label>
        <input type="number" name="stock" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Poster</label>
        <input type="file" name="poster" class="form-control-file">
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="/menu" class="btn btn-secondary">Kembali</a>
</form>
@endsection
