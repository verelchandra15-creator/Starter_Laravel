{{-- Layout Horizontal Tabler UI (Top Header + Menu Bar Horizontal + Page Header) --}}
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
        .welcome-card {
            background: linear-gradient(135deg, #ffffff 0%, #eef5fc 100%);
        }
    </style>
</head>
<body>
<div class="page">
    <!-- Top Header -->
    <header class="navbar navbar-expand-md d-print-none">
        <div class="container-xl">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <h1 class="navbar-brand navbar-brand-autodark d-none-navbar-horizontal pe-0 pe-md-3">
                <a href="{{ route('dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                    <span class="avatar avatar-sm bg-primary text-white fw-bold">M</span>
                    <span class="fw-bold">PT MAKL</span>
                </a>
            </h1>
            <div class="navbar-nav flex-row order-md-last">
                <div class="nav-item d-none d-md-flex me-3">
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">
                        <i class="ti ti-file-analytics me-1"></i> Laporan
                    </a>
                </div>
                <div class="nav-item dropdown">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                        <span class="avatar avatar-sm bg-blue-lt fw-bold">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</span>
                        <div class="d-none d-xl-block ps-2">
                            <div class="fw-medium">{{ auth()->user()->name ?? 'User' }}</div>
                            <div class="mt-1 small text-secondary">{{ auth()->user()->email ?? '' }}</div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <a href="{{ route('users.index') }}" class="dropdown-item">
                            <i class="ti ti-users me-2"></i> Manajemen User
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="ti ti-logout me-2"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Horizontal Navigation Bar -->
    <header class="navbar-expand-md">
        <div class="collapse navbar-collapse" id="navbar-menu">
            <div class="navbar">
                <div class="container-xl">
                    <ul class="navbar-nav">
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
                        <li class="nav-item dropdown {{ request()->routeIs('production-lines.*','machines.*','products.*','shifts.*') ? 'active' : '' }}">
                            <a class="nav-link dropdown-toggle" href="#navbar-master" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-database"></i></span>
                                <span class="nav-link-title">Data Master</span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('production-lines.index') }}">Lini Produksi</a>
                                <a class="dropdown-item" href="{{ route('machines.index') }}">Mesin</a>
                                <a class="dropdown-item" href="{{ route('products.index') }}">Produk</a>
                                <a class="dropdown-item" href="{{ route('shifts.index') }}">Shift Kerja</a>
                            </div>
                        </li>
                        <li class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('reports.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-file-analytics"></i></span>
                                <span class="nav-link-title">Laporan & Export</span>
                            </a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('users.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block"><i class="ti ti-users"></i></span>
                                <span class="nav-link-title">Manajemen User</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <div class="page-wrapper">
        <!-- Page header -->
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md">
                        <div class="page-pretitle">@yield('page_pretitle', 'OVERVIEW')</div>
                        <h2 class="page-title">@yield('page_title', 'Dashboard')</h2>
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
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js" defer></script>
@stack('scripts')
</body>
</html>
