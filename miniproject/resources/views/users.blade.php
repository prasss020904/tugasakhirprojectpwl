@extends('layouts.main')
@section('title', 'Users:')
@section('content')
    <div class="card">
        <div class="card-header">
            <a href="/users/addform" class="btn btn-primary"><i class="bi bi-plus-square"></i> Users</a>
        </div>
        <div class="card-body">
            <!-- POPUP -->
            @if (session('alert'))
             <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>{{session('alert')}}</strong> 
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>
            @endif
            <table id="example" class="display" style="width: 100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>E-mail</th>
                        <th>foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usr as $idx => $m)
<tr>
    <td>{{ $idx + 1 }}</td>
    <td>{{ $m->name }}</td>
    <td>{{ $m->email }}</td>
    <td>
        @if($m->foto)
            <img src="{{ asset('storage/foto/' . $m->foto) }}" alt="{{ $m->foto }}" width="80" height="80">
        @else
            <img src="{{ asset('storage/foto/no-image.jpeg') }}" alt="No Image" width="80" height="80">
        @endif
    </td>

    <td>
        <a href="/users/delete/{{ $m->id }}" 
           class="btn btn-danger">
            <i class="bi bi-trash3"></i>
        </a>
    </td>
</tr>
@endforeach
                </tbody>
            </table>
    </div>
@endsection
