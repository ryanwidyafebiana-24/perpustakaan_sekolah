<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PerpustakaanSekolah</title>

    <!-- Font Awesome -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/dashboard">

                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-book"></i>
                </div>

                <div class="sidebar-brand-text mx-3">
                    Perpustakaan
                </div>

            </a>

            <hr class="sidebar-divider my-0">

            <!-- Dashboard -->
            <li class="nav-item active">

                <a class="nav-link" href="/dashboard">

                    <i class="fas fa-fw fa-tachometer-alt"></i>

                    <span>Dashboard</span>

                </a>

            </li>

            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Master Data
            </div>

            <!-- Buku -->
            @auth
            @if(auth()->user()->role == 'admin')
            <li class="nav-item">

                <a class="nav-link" href="/buku">

                    <i class="fas fa-fw fa-book"></i>

                    <span>Data Buku</span>

                </a>

            </li>

            <!-- Anggota -->
            <li class="nav-item">

                <a class="nav-link" href="/anggota">

                    <i class="fas fa-fw fa-users"></i>

                    <span>Anggota</span>

                </a>

            </li>

            <!-- Transaksi -->
            <li class="nav-item">

                <a class="nav-link" href="/transaksi">

                    <i class="fas fa-fw fa-exchange-alt"></i>

                    <span>Transaksi</span>

                </a>

            </li>

            <li class="nav-item">

                <a class="nav-link" href="/login">

                    <i class="fas fa-fw fa-home"></i>

                    <span>Log Out</span>

                </a>

            </li>


            <hr class="sidebar-divider">

            <!-- Sidebar Toggler -->
            <div class="text-center d-none d-md-inline">

                <button class="rounded-circle border-0" id="sidebarToggle"></button>

            </div>
            @elseif(auth()->user()->role == 'user')

            <li class="nav-item">

                <a class="nav-link" href="/buku">

                    <i class="fas fa-fw fa-book"></i>

                    <span>Data Buku</span>

                </a>

            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('peminjaman') }}">
                    <i class="fas fa-fw fa-hand-holding"></i>
                    <span>Pinjam Buku</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('pengembalian') }}">
                    <i class="fas fa-fw fa-undo-alt"></i>
                    <span>Kembalikan Buku</span>
                </a>
            </li>
            <li class="nav-item">

                <a class="nav-link" href="/login">

                    <i class="fas fa-fw fa-home"></i>

                    <span>Log Out</span>

                </a>

            </li>
            <hr class="sidebar-divider">

            <!-- Sidebar Toggler -->
            <div class="text-center d-none d-md-inline">

                <button class="rounded-circle border-0" id="sidebarToggle"></button>

            </div>
            @endif
            @endauth
        </ul>
        <!-- End Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">

                        <i class="fa fa-bars"></i>

                    </button>

                    <!-- Search -->
                    <form action="/buku"
                        method="GET"
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">

                        <div class="input-group">

                            <input type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control bg-light border-0 small"
                                placeholder="Cari Buku...">

                            <div class="input-group-append">

                                <button class="btn btn-primary" type="submit">

                                    <i class="fas fa-search fa-sm"></i>

                                </button>

                            </div>

                        </div>

                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Notifications -->
                        <li class="nav-item dropdown no-arrow mx-1">

                            <a class="nav-link dropdown-toggle" href="#">

                                <i class="fas fa-bell fa-fw"></i>

                                <span class="badge badge-danger badge-counter">
                                    3+
                                </span>

                            </a>

                        </li>

                        <!-- Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">

                            <a class="nav-link dropdown-toggle" href="#">

                                <i class="fas fa-envelope fa-fw"></i>

                                <span class="badge badge-danger badge-counter">
                                    7
                                </span>

                            </a>

                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- User -->
                        <li class="nav-item dropdown no-arrow">

                            <a class="nav-link dropdown-toggle" href="#">

                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    {{ Auth::user()->name }} ({{ Auth::user()->role }})
                                </span>

                                <img class="img-profile rounded-circle"
                                    src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">

                            </a>

                        </li>

                    </ul>

                </nav>
                <!-- End Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    @yield('content')

                </div>
                <!-- End Page Content -->

            </div>
            <!-- End Main Content -->

        </div>
        <!-- End Content Wrapper -->

    </div>
    <!-- End Page Wrapper -->

    <!-- JQuery -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>

    <!-- Bootstrap -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- JQuery Easing -->
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- SB Admin 2 -->
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

</body>

</html>