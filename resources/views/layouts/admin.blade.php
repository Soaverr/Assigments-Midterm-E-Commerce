<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — SOA FOOD</title>
    <script>
        (function(){var t=localStorage.getItem('sg-theme')||(matchMedia('(prefers-color-scheme:dark)').matches?'dark':'light');document.documentElement.setAttribute('data-bs-theme',t);document.documentElement.setAttribute('data-theme',t);})();
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/admin-theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed admin-body">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link header-menu" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
            <li class="nav-item d-none d-sm-inline-block"><span class="nav-link page-context">{{ trim($__env->yieldContent('title', 'Dashboard')) }}</span></li>
        </ul>
        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item mr-2">
                <button type="button" class="admin-theme-btn" data-theme-toggle aria-label="Toggle dark mode">
                    <i class="fas fa-moon"></i>
                </button>
            </li>
            <li class="nav-item"><a href="{{ route('home') }}" class="nav-link header-action" target="_blank"><i class="fas fa-external-link-alt mr-1"></i> View store</a></li>
            <li class="nav-item">
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline m-0">@csrf
                    <button type="submit" class="btn btn-link nav-link header-action logout-action"><i class="fas fa-sign-out-alt mr-1"></i> Logout</button>
                </form>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <span class="brand-mark"><i class="fas fa-leaf"></i></span>
            <span class="brand-text font-weight-bold">SOA FOOD <small>ADMIN</small></span>
        </a>
        <div class="sidebar">
            <nav class="mt-4 px-2">
                <div class="sidebar-label">Workspace</div>
                @php
                    $links = [
                        ['route' => 'admin.dashboard', 'icon' => 'fa-tachometer-alt', 'label' => 'Dashboard'],
                        ['route' => 'admin.products.index', 'icon' => 'fa-box', 'label' => 'Products'],
                        ['route' => 'admin.categories.index', 'icon' => 'fa-tags', 'label' => 'Categories'],
                        ['route' => 'admin.orders.index', 'icon' => 'fa-shopping-bag', 'label' => 'Orders'],
                        ['route' => 'admin.payments.index', 'icon' => 'fa-credit-card', 'label' => 'Payments'],
                        ['route' => 'admin.customers.index', 'icon' => 'fa-users', 'label' => 'Customers'],
                        ['route' => 'admin.riders.index', 'icon' => 'fa-bicycle', 'label' => 'Riders'],
                        ['route' => 'admin.banners.index', 'icon' => 'fa-image', 'label' => 'Banners'],
                    ];
                @endphp
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
                    @foreach($links as $link)
                    <li class="nav-item">
                        <a href="{{ route($link['route']) }}" class="nav-link {{ request()->routeIs(str_replace('.index', '.*', $link['route'])) || request()->routeIs($link['route']) ? 'active' : '' }}">
                            <i class="nav-icon fas {{ $link['icon'] }}"></i>
                            <p>{{ $link['label'] }} @if($link['label'] === 'Orders')<span class="nav-dot"></span>@endif</p>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper p-3 p-md-4">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show admin-alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
        @endif
        @yield('content')
    </div>

    <footer class="main-footer text-sm">
        <strong>SOA FOOD Admin</strong> &copy; {{ date('Y') }}
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('js/theme.js') }}?v=2"></script>
<script>
$(function(){
    $('.datatable').DataTable({ responsive: true, pageLength: 10 });
});
</script>
@stack('scripts')
</body>
</html>
