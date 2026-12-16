<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kedai Kopi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: system-ui, -apple-system, sans-serif; }
        .navbar { box-shadow: 0 1px 3px rgba(0,0,0,0.1); background-color: white !important; }
        .navbar-brand { color: #5f6368 !important; font-size: 22px; }
        .card { border-radius: 8px; border: none; }
        .card-header { border-top-left-radius: 8px !important; border-top-right-radius: 8px !important; }
        .btn-hamburger { border: none; background: transparent; font-size: 24px; color: #5f6368; padding: 0 15px 0 0; }
        .offcanvas-header { border-bottom: 1px solid #e0e0e0; }
        .sidebar-category {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #80868b;
            padding: 14px 24px 6px 24px;
        }
        .nav-link-sidebar { color: #3c4043; padding: 10px 24px; border-radius: 0 24px 24px 0; margin-right: 16px; font-weight: 500; text-decoration: none; display: block; }
        .nav-link-sidebar:hover, .nav-link-sidebar.active { background-color: #f1f3f4; color: #1a73e8; }
    </style>
</head>
<body>

    <!-- Navigasi Utama -->
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container-fluid px-3">
            <div class="d-flex align-items-center">
                <button class="btn-hamburger" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                    ☰
                </button>
                <a class="navbar-brand fw-bold mb-0" href="/laporan?menu=dashboard">Sistem Kedai Kopi</a>
            </div>
        </div>
    </nav>

    <!-- Sidebar Samping Kiri -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel" style="width: 280px;">
        <div class="offcanvas-header py-3">
            <h5 class="offcanvas-title fw-bold text-secondary" id="sidebarMenuLabel">Sistem Kedai Kopi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0 pt-2">
            <!-- Kategori 1: Data Master -->
            <div class="sidebar-category">Data Master</div>
            <ul class="list-unstyled mb-2">
                <li><a class="nav-link-sidebar" href="/laporan?menu=dashboard">Dashboard</a></li>

                @if(session('user_role') == 'Admin')
                    <li><a class="nav-link-sidebar" href="{{ route('produk.index') }}">Barang</a></li>
                    <li><a class="nav-link-sidebar" href="{{ route('master.show', 'pemasok') }}">Vendor</a></li>
                    <li><a class="nav-link-sidebar" href="/master/satuan_barang">Satuan</a></li>
                    <li><a class="nav-link-sidebar" href="{{ route('margin.index') }}">Margin Penjualan</a></li>
                @endif
            </ul>

            <!-- Kategori 2: Transaksi -->
            <div class="sidebar-category">Transaksi</div>
            <ul class="list-unstyled">
                <li><a class="nav-link-sidebar" href="/kasir">Penjualan (Kasir)</a></li>

                @if(session('user_role') == 'Admin')
                    <li><a class="nav-link-sidebar" href="{{ route('pengadaan.index') }}">Pengadaan Barang</a></li>
                    <li><a class="nav-link-sidebar" href="{{ route('penerimaan.index') }}">Penerimaan Barang</a></li>
                @endif

                <li><a class="nav-link-sidebar" href="/laporan?menu=riwayat">Riwayat Penjualan</a></li>

                @if(session('user_role') == 'Admin')
                    <li><a class="nav-link-sidebar" href="{{ route('master.show', 'mutasi_stok') }}">Kartu Stok</a></li>
                @endif

                <hr class="my-2">
                <li class="px-3 py-1 small text-muted">
                    Login sebagai: <strong>{{ session('user_nama', 'Admin') }}</strong> ({{ session('user_role', 'Admin') }})
                </li>
                <li>
                    <a class="nav-link-sidebar text-danger fw-semibold" href="/logout"
                       onclick="return confirm('Yakin ingin logout?')">
                        Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Kontainer Utama -->
    <div class="container pb-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('konten')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>