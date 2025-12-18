@extends('layouts.main')
@section('title', 'User:')

@section('content')
    <div class="card">
        <div class="card-header"></div>
        <div class="card-body">
            <form action="/updatepass" method="post">
                @csrf
                @method('PUT')
                @if (session('alert'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>{{ session('alert') }}</strong>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
                <div class="form-group">
                    <label for="password_lama">Password Lama</label>
                    <input type="password" name="password_lama" id="password" class="form-control">
                </div>
                <div class="form-group">
                    <label for="password_baru">Password Baru</label>
                    <input type="password" name="password_baru" id="password" class="form-control">
                </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
@endsection
