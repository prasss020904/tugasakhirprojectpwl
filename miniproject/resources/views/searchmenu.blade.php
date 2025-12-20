<!doctype html>
<html lang="en">
<head>
  <title>Search Menu</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body>
<div class="container pt-5">
    <h3 class="mb-4">Cari Menu Restoran</h3>

    <form action="/actsearchmenu" method="GET">
        <div class="form-group">
            <label>Nama Menu</label>
            <input type="text" name="cari" class="form-control" placeholder="contoh: ayam">
        </div>

        <div class="form-group">
            <label>Filter Harga</label>
            <select name="harga" class="form-control">
                <option value="">-- Semua --</option>
                <option value="murah">Termurah</option>
                <option value="mahal">Termahal</option>
            </select>
        </div>

        <div class="form-group">
            <label>Stok</label>
            <select name="stok" class="form-control">
                <option value="">-- Semua --</option>
                <option value="ada">Tersedia</option>
            </select>
        </div>

        <button type="submit" class="btn btn-info">Cari Menu</button>
    </form>
</div>
</body>
</html>
