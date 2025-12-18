<!doctype html>
<html lang="en">
  <head>
    <title>Search Menu:</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
  </head>

  <body>
      <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 bg-info py-4"></div>
        </div>
      </div>

      <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!-- FORM SEARCH -->
                <form action="/actsearchmenu" method="GET">
                    @csrf
                    <div class="form-group pt-3">
                        <label for="cari">Cari</label>
                        <input type="text" id="cari" name="cari" class="form-control" placeholder="Masukan Kata Kunci">
                    </div>
                    <button type="submit" class="btn btn-info">Cari</button>
                </form>
            </div>
        </div>
      </div>

    <!-- Script -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
  </body>
</html>
