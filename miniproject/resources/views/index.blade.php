@extends('layouts.main')

@section('title', 'Daftar Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Daftar Produk</h2>
    <a href="/create" class="btn btn-primary"><i class="bi bi-plus-square"></i> Tambah Produk</a>
</div>

@if (session('alert'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>{{ session('alert') }}</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<table id="example" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Poster</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($menu as $idx => $item)
        <tr>
            <td>{{ $idx + 1 }}</td>
            <td>
                @if($item->poster)
                    <img src="{{ asset('storage/poster/' . $item->poster) }}" width="80" height="80">
                @else
                    <img src="{{ asset('storage/poster/no-image.jpeg') }}" width="80" height="80">
                @endif
            </td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->description }}</td>
            <td>Rp {{ number_format($item->price) }}</td>
            <td>{{ $item->stock }}</td>
            <td>
                <a href="/edit/{{ $item->id }}" class="btn btn-success"><i class="bi bi-pencil-square"></i></a>
                <a href="/delete/{{ $item->id }}" class="btn btn-danger"><i class="bi bi-trash3"></i></a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
