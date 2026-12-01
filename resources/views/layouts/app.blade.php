<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UKS') - UKS Gokil</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-uks.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --uks-hijau: #146c43;
            --uks-hijau-gelap: #0f3d2a;
            --uks-latar: #f3f5f7;
            --sidebar-lebar: 240px;
        }

        body {
            background: var(--uks-latar);
            color: #1f2937;
        }

        .sidebar {
            --bs-offcanvas-bg: var(--uks-hijau-gelap);
            --bs-offcanvas-width: var(--sidebar-lebar);
            background-color: var(--uks-hijau-gelap) !important;
            color: #fff;
        }

        @media (min-width: 992px) {
            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                width: var(--sidebar-lebar);
            }

            .konten {
                margin-left: var(--sidebar-lebar);
            }
        }

        .sidebar .brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .sidebar .brand-nama {
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .sidebar .brand-sub {
            font-size: .78rem;
            color: rgba(255, 255, 255, .6);
        }

        .sidebar .menu-label {
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .45);
            padding: 1.25rem 1.25rem .5rem;
        }

        .sidebar .menu-link {
            display: block;
            padding: .7rem 1.25rem;
            color: rgba(255, 255, 255, .8);
            text-decoration: none;
            border-left: 3px solid transparent;
        }

        .sidebar .menu-link:hover {
            background: rgba(255, 255, 255, .06);
            color: #fff;
        }

        .sidebar .menu-link.active {
            background: rgba(255, 255, 255, .1);
            border-left-color: #75b798;
            color: #fff;
            font-weight: 600;
        }

        .sidebar .akun {
            border-top: 1px solid rgba(255, 255, 255, .1);
            padding: 1rem 1.25rem;
        }

        .topbar {
            background: var(--uks-hijau-gelap);
            color: #fff;
        }

        .card {
            border: none;
            border-radius: .75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .06), 0 1px 2px rgba(0, 0, 0, .04);
        }

        .judul-halaman {
            font-weight: 700;
            margin-bottom: 0;
        }

        .table thead th {
            font-size: .78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #6b7280;
            background: #f9fafb;
            border-bottom-width: 1px;
        }

        .btn-success {
            background: var(--uks-hijau);
            border-color: var(--uks-hijau);
        }

        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>
@auth
    <div class="topbar d-lg-none d-flex justify-content-between align-items-center px-3 py-2">
        <span class="d-flex align-items-center gap-2 fw-bold">
            <img src="{{ asset('logo-uks.svg') }}" alt="Logo UKS Gokil" width="28" height="28">
            UKS Gokil
        </span>
        <button class="btn btn-sm btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">Menu</button>
    </div>

    <aside class="sidebar offcanvas-lg offcanvas-start d-flex flex-column" tabindex="-1" id="sidebar">
        <div class="brand d-flex justify-content-between align-items-start">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('logo-uks.svg') }}" alt="Logo UKS Gokil" width="42" height="42">
                <div>
                    <div class="brand-nama">UKS Gokil</div>
                    <div class="brand-sub">Unit Kesehatan Sekolah</div>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
        </div>

        <nav class="flex-grow-1">
            <div class="menu-label">Menu Utama</div>
            <a class="menu-link {{ request()->is('kunjungan*') ? 'active' : '' }}" href="{{ route('kunjungan.index') }}">Kunjungan</a>
            <a class="menu-link {{ request()->is('siswa*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">Data Siswa</a>
            <a class="menu-link {{ request()->is('obat*') ? 'active' : '' }}" href="{{ route('obat.index') }}">Data Obat</a>
        </nav>

        <div class="akun">
            <div class="small text-white-50">Login sebagai</div>
            <div class="fw-semibold mb-2">{{ auth()->user()->name }}</div>
            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin logout?')">
                @csrf
                <button class="btn btn-sm btn-outline-light w-100">Logout</button>
            </form>
        </div>
    </aside>

    <main class="konten">
        <div class="container-fluid px-3 px-lg-4 py-4">
            @include('layouts._alert')
            @yield('content')
        </div>
    </main>
@else
    <main class="container py-5">
        @include('layouts._alert')
        @yield('content')
    </main>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
