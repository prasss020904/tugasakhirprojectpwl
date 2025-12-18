<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css">
    <title>@yield('title')</title>
  </head>
  <body>

    <div class="row py-2 bg-primary">
        <div class="col text-right">
            <div class="dropdown">
                <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="bi bi-person-fill"></i> User
                </button>

                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">

                    <a class="dropdown-item" href="#">
                        <div class="media">
                            <img src="{{Auth::user()->foto ? asset('/storage/foto/'.Auth::user()->foto)
                            : asset('/storage/foto/no-image.png')}}"
                                 width="50" height="50" class="align-self-center mr-3 rounded-circle" alt="UserPhoto">
                            <div class="media-body">
                                <h5 class="mt-0">{{Auth::user()->name}}</h5>
                                <small><i class="bi bi-clock"></i> Pkl 16.00 WIB</small>
                            </div>
                        </div>
                    </a>

                    <a class="dropdown-item" href="/changepass"><i class="bi bi-gear"></i> Settings</a>
                    <a class="dropdown-item" href="/logout"><i class="bi bi-box-arrow-right"></i> Logout</a>

                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar + Konten -->
    <div class="row vh-100">

        <!-- SIDEBAR -->
        <div class="col-md-2 bg-light vh-100">
            <div class="nav flex-column nav-pills mt-3">

                <a class="nav-link {{ (($key ?? '') == 'menu') ? 'active' : '' }}" href="/menu">
                    <i class="bi bi-list"></i> Menu
                </a>

                <a class="nav-link {{ (($key ?? '') == 'users') ? 'active' : '' }}" href="/users">
                    <i class="bi bi-people"></i> Users
                </a>

            </div>
        </div>

        <!-- KONTEN -->
         <div class="col-md-10 border vh-100">
            <div class="card mt-3">
                <div class="card-header"></div>
                <div class="card-body">
                    @yield('content')
                </div>
            </div>
        </div>

    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    <script>
      new DataTable('#example');
    </script>

  </body>
</html>
