
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TechZone Computer</title>

    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            min-height: calc(100vh - 56px);
            background-color: #212529;
            color: white;
            padding: 20px 15px;
            flex-shrink: 0;
        }

        .sidebar h5 {
            padding: 10px;
            margin-bottom: 20px;
            color: white;
        }

        .sidebar a {
            display: block;
            color: #ced4da;
            text-decoration: none;
            padding: 11px 15px;
            margin-bottom: 5px;
            border-radius: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #0d6efd;
            color: white;
        }

        .sidebar .menu-label {
            color: #adb5bd;
            font-size: 12px;
            margin: 20px 10px 8px;
            text-transform: uppercase;
        }

        .main-content {
            flex: 1;
            padding: 25px;
            min-width: 0;
        }

        @media (max-width: 767px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }

            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>
<div id="app">

    <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
        <div class="container-fluid px-4">

            <a class="navbar-brand fw-bold"
               href="{{ Auth::check() && Auth::user()->idrole == 2 ? route('kasir.dashboard') : route('admin.dashboard') }}">
                TECHZONE COMPUTER
            </a>

            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            {{ Auth::user()->username }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item"
                               href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                               document.getElementById('logout-form').submit();">
                                Logout
                            </a>

                            <form id="logout-form"
                                  action="{{ route('logout') }}"
                                  method="POST"
                                  class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    @auth
        <div class="d-md-flex">

            <aside class="sidebar">

                @if(Auth::user()->idrole == 1)

                    <h5>ADMIN PANEL</h5>

                    <div class="menu-label">Menu Utama</div>

                    <a href="{{ route('admin.dashboard') }}"
                       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <div class="menu-label">Master Data</div>   

                    <a href="{{ route('admin.barang.index') }}"
                        class="{{ request()->routeIs('admin.barang.*') ? 'active' : '' }}">
                        Data Barang
                    </a>

                    <a href="{{ route('admin.satuan.index') }}"
                        class="{{ request()->routeIs('admin.satuan.*') ? 'active' : '' }}">
                        Data Satuan
                    </a>

                    <a href="{{ route('admin.vendor.index') }}"
                        class="{{ request()->routeIs('admin.vendor.*') ? 'active' : '' }}">
                        Data Vendor
                    </a>

                    <a href="{{ route('admin.user.index') }}"
                        class="{{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                        Data Pengguna
                    </a>

                    <a href="{{ route('admin.margin-penjualan.index') }}"
                        class="{{ request()->routeIs('admin.margin-penjualan.*') ? 'active' : '' }}">
                        Margin Penjualan
                    </a>

                    <div class="menu-label">Transaksi</div>

                    <a href="{{ route('admin.pengadaan.index') }}"
                       class="{{ request()->routeIs('admin.pengadaan.*') ? 'active' : '' }}">
                        Pengadaan
                    </a>

                    <a href="{{ route('admin.penerimaan.index') }}"
                       class="{{ request()->routeIs('admin.penerimaan.*') ? 'active' : '' }}">
                        Penerimaan
                    </a>

                    <a href="{{ route('admin.penjualan.index') }}"
                       class="{{ request()->routeIs('admin.penjualan.*') ? 'active' : '' }}">
                        Penjualan
                    </a>

                    <a href="{{ route('admin.kartu-stok.index') }}"
                        class="nav-link {{ request()->routeIs('admin.kartu-stok.*') ? 'active' : '' }}">
                        Kartu Stok
                    </a>


                @elseif(Auth::user()->idrole == 2)

                    <h5>KASIR PANEL</h5>

                    <div class="menu-label">Menu Utama</div>

                    <a href="{{ route('kasir.dashboard') }}"
                       class="{{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <div class="menu-label">Transaksi</div>

                    <a href="{{ route('kasir.penjualan.create') }}"
                       class="{{ request()->routeIs('kasir.penjualan.create') || request()->routeIs('kasir.penjualan.store') ? 'active' : '' }}">
                        Buat Penjualan
                    </a>

                    <a href="{{ route('kasir.dashboard') }}"
                       class="{{ request()->routeIs('kasir.penjualan.show') ? 'active' : '' }}">
                        Riwayat Penjualan
                    </a>

                @endif

            </aside>

            <main class="main-content">
                @yield('content')
            </main>

        </div>
    @else
        <main class="py-4">
            @yield('content')
        </main>
    @endauth

</div>
</body>
</html>
