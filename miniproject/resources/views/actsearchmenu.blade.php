<!doctype html>
<html lang="en">
  <head>
    <title>Hasil Pencarian Menu</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  </head>

  <body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 bg-info py-4"></div>
        </div>
    </div>

    <div class="container pt-4">
        <div class="row">
            <div class="col-md-12 bg-info py-4">
                <div class="row">

                    @foreach($data as $menu)
                    <div class="col-md-4">
                        <div class="card mb-4">
                        <img src="{{ asset('/storage/poster/' . $menu->poster) }}" 
                        alt="{{ $menu->poster }}"class="card-img-top" height="200">
                        <div class="card-body">
                            <div class="card-body">
                                <h5 class="card-title">{{ $menu->name }}</h5>
                                <h5 class="card-title">{{ $menu->description }}</h5>
                                <h5 class="card-title">{{ $menu->price }}</h5>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
  </body>
</html>
