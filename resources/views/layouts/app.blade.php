{{-- Layout utama Tabler UI: memuat sidebar menu, header halaman, notifikasi, dan tombol Keluar --}}
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>@yield('title', 'MAKL — Monitoring Produksi')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css"/>
    <style>
        @import url('https://rsms.me/inter/inter.css');
        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }
        body { font-feature-settings: "cv03", "cv04", "cv11"; }
        .num { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body>
<div class="page">
    <!-- Sidebar -->
    <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <h1 class="navbar-brand navbar-brand-autodark">
                <a href="{{ route('dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm bg-azure text-white fw-bold">M</span>
                    <span>PT MAKL</span>
                </a>
            </h1>
            <div class="collapse navbar-collapse" id="sidebar-menu">
                <ul class="navbar-nav pt-lg-3">
                    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-home"></i></span>
                            <span class="nav-link-title">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('production-plans.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('production-plans.index') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-target-arrow"></i></span>
                            <span class="nav-link-title">Target Produksi</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('production-outputs.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('production-outputs.index') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-package"></i></span>
                            <span class="nav-link-title">Hasil & Reject</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('downtimes.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('downtimes.index') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-tool"></i></span>
                            <span class="nav-link-title">Downtime Mesin</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('reports.index') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-file-analytics"></i></span>
                            <span class="nav-link-title">Laporan & Export</span>
                        </a>
                    </li>

                    <li class="nav-item mt-3 px-3 text-uppercase text-secondary" style="font-size: 0.68rem; letter-spacing: 0.08em;">
                        Data Master
                    </li>
                    <li class="nav-item {{ request()->routeIs('production-lines.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('production-lines.index') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-hierarchy-2"></i></span>
                            <span class="nav-link-title">Lini Produksi</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('machines.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('machines.index') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-cpu"></i></span>
                            <span class="nav-link-title">Mesin</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('products.index') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-bed"></i></span>
                            <span class="nav-link-title">Produk</span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('shifts.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('shifts.index') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-clock"></i></span>
                            <span class="nav-link-title">Shift Kerja</span>
                        </a>
                    </li>
                    <li class="nav-item mt-3 px-3 text-uppercase text-secondary" style="font-size: 0.68rem; letter-spacing: 0.08em;">
                        Pengaturan
                    </li>
                    <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('users.index') }}">
                            <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-users"></i></span>
                            <span class="nav-link-title">Manajemen User</span>
                        </a>
                    </li>
                    <li class="nav-item mt-auto pt-3 border-top border-secondary border-opacity-25">
                        <div class="px-3 py-1 text-secondary small text-truncate">
                            <i class="ti ti-user me-1"></i> {{ auth()->user()->name ?? 'User' }}
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link text-danger w-100 text-start border-0 bg-transparent">
                                <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-logout"></i></span>
                                <span class="nav-link-title">Keluar</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </aside>

    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md">
                        <div class="page-pretitle">@yield('page_pretitle', 'PT Mega Andalan Kalasan')</div>
                        <h2 class="page-title">@yield('page_title', 'Monitoring Produksi')</h2>
                    </div>
                    <div class="col-12 col-md-auto ms-md-auto d-print-none">
                        <div class="btn-list flex-wrap">
                            @yield('page_actions')
                            <a href="{{ route('production-outputs.index') }}" class="btn btn-primary d-inline-flex align-items-center">
                                <i class="ti ti-plus me-1"></i> Input Hasil Shift
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page body -->
        <div class="page-body">
            <div class="container-xl">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div><i class="ti ti-check alert-icon me-2"></i></div>
                            <div>{{ session('success') }}</div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <div class="d-flex">
                            <div><i class="ti ti-alert-circle alert-icon me-2"></i></div>
                            <div>
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <footer class="footer footer-transparent d-print-none">
            <div class="container-xl">
                <div class="row text-center align-items-center flex-row-reverse">
                    <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                        <ul class="list-inline list-inline-dots mb-0">
                            <li class="list-inline-item">MAKL — Aplikasi Monitoring Produksi</li>
                            <li class="list-inline-item">Kalasan, Sleman, Yogyakarta</li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
@stack('scripts')
</body>
</html>
