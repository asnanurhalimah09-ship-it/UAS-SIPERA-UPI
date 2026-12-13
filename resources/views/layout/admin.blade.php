<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin SIPERA-UPI</title>

    <!-- SEO Optimization -->
    <meta name="description" content="Admin Sistem Peminjaman Ruangan Kampus UPI">
    <meta name="author" content="Admin SIPERA">

    <!-- SB Admin (Start Bootstrap) -->
    <link href="{{ asset('assetsAdmin/css/styles.css') }}" rel="stylesheet">
    <!-- Font Awesome (ikon bawaan SB Admin), disalin lokal supaya bisa offline -->
    <script src="{{ asset('assetsAdmin/libs/fontawesome/js/all.min.js') }}"></script>
    @stack('styles')
</head>

<body class="sb-nav-fixed">

    <!-- START: Top Navbar Component -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand -->
        <a class="navbar-brand ps-3" href="{{ route('admin.dashboard') }}">Admin SIPERA</a>

        <!-- Sidebar Toggle -->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button"
            aria-label="Toggle Navigation">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Nama admin dan tombol Logout -->
        <ul class="navbar-nav ms-auto me-3 me-lg-4 align-items-center gap-2">
            <li class="nav-item">
                <span class="navbar-text">{{ Auth::user()->name }}</span>
            </li>
            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm"
                        onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                </form>
            </li>
        </ul>
    </nav>
    <!-- END: Top Navbar Component -->

    <div id="layoutSidenav">

        @include('layout.sidebar-admin')

        <!-- ==========================================
           START: Main Content Area
           ========================================== -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">

                    <!-- START: Page Header -->
                    <h1 class="mt-4"> @yield('title') </h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active"> @yield('subtitle') </li>
                    </ol>
                    <!-- END: Page Header -->

                    <!-- START: Page Content Area -->
                    @yield('content')
                    <!-- END: Page Content Area -->

                </div>
            </main>

            <!-- START: Footer Component -->
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">&copy; 2026 SIPERA-UPI. All Rights Reserved.</div>
                    </div>
                </div>
            </footer>
            <!-- END: Footer Component -->
        </div>
        <!-- ==========================================
           END: Main Content Area
           ========================================== -->
    </div>

    <!-- Bootstrap 5 bundle (dropdown, alert yang bisa ditutup) + script SB Admin -->
    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/scripts.js') }}"></script>
    @stack('scripts')
</body>

</html>