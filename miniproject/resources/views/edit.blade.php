@extends('layouts.main')

@section('title', 'Edit Produk')

@section('content')
<h2>Edit Produk</h2>

<form action="/update/{{ $menu->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control" value="{{ $menu->name }}">
    </div>

    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" rows="3">{{ $menu->description }}</textarea>
    </div>

    <div class="form-group">
        <label>Harga</label>
        <input type="number" name="price" class="form-control" value="{{ $menu->price }}">
    </div>

    <div class="form-group">
        <label>Stok</label>
        <input type="number" name="stock" class="form-control" value="{{ $menu->stock }}">
    </div>

    <div class="form-group">
        <label>Poster Sekarang</label><br>
        @if($menu->poster)
            <img src="{{ asset('storage/poster/' . $menu->poster) }}" width="100" height="100">
        @else
            <img src="{{ asset('storage/poster/no-image.jpeg') }}" width="100" height="100">
        @endif
    </div>

    <div class="form-group">
        <label>Ganti Poster (opsional)</label>
        <input type="file" name="poster" class="form-control-file">
    </div>

    <button type="submit" class="btn btn-success">Perbarui</button>
    <a href="/menu" class="btn btn-secondary">Kembali</a>
</form>
@endsection
