<!doctype html>
<html lang="en">
<head>
    <title>Hasil Pencarian Menu</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h3>Hasil Pencarian</h3>

    <div class="row">
        @forelse($data as $menu)
        <div class="col-md-4">
            <div class="card mb-4">

                @if($menu->poster)
                    <img src="{{ asset('/storage/poster/'.$menu->poster) }}" class="card-img-top" height="200">
                @else
                    <img src="{{ asset('/storage/poster/no-image.jpeg') }}" class="card-img-top" height="200">
                @endif

                <div class="card-body">
                    <h5 class="card-title">{{ $menu->name }}</h5>
                    <p class="card-text">{{ $menu->description }}</p>
                    <p class="card-text">Rp {{ number_format($menu->price) }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-warning">
                Menu tidak ditemukan
            </div>
        </div>
        @endforelse
    </div>
</div>

</body>
</html>
