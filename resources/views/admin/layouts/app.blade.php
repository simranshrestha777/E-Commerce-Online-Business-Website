<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Shop :: Administrative Panel</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('admin-assets/plugins/fontawesome-free/css/all.min.css') }}">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('admin-assets/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/custom.css') }}">

    <style>
        :root {
            --pastel-blue: #a7c7e7;
            --pastel-pink: #f7c6d9;
            --light-bg: #fefefe;
            --text-dark: #333;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--pastel-blue) 0%, var(--pastel-pink) 100%);
            min-height: 100vh;
        }

        .main-header {
            background: rgba(255, 255, 255, 0.9);
            border-bottom: 2px solid var(--pastel-blue);
            box-shadow: 0 4px 8px rgba(167, 199, 231, 0.3);
        }

        .navbar-nav .nav-link {
            color: var(--text-dark);
            font-weight: 500;
        }

        .navbar-nav .nav-link:hover {
            color: #007bff;
        }

        .main-sidebar {
            background: linear-gradient(180deg, var(--pastel-blue), var(--pastel-pink));
            color: #fff;
        }

        .main-sidebar .brand-link {
            background: rgba(255, 255, 255, 0.15);
            border-bottom: none;
        }

        .nav-sidebar .nav-link {
            color: #fff !important;
            font-weight: 500;
        }

        .nav-sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 10px;
        }

        .content-wrapper {
            background-color: var(--light-bg);
            border-top-left-radius: 25px;
            border-top-right-radius: 25px;
            box-shadow: 0 -3px 15px rgba(0,0,0,0.1);
            padding: 20px;
        }

        footer.main-footer {
            background: rgba(255, 255, 255, 0.85);
            border-top: 2px solid var(--pastel-pink);
            color: var(--text-dark);
            text-align: center;
            padding: 10px;
            font-weight: 500;
        }

        .dropdown-menu {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .dropdown-item {
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: var(--pastel-blue);
            color: #fff !important;
        }

        .img-circle {
            border: 2px solid var(--pastel-pink);
            box-shadow: 0 0 8px rgba(247, 198, 217, 0.6);
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link p-0 pr-3" data-toggle="dropdown" href="#">
                    <img src="{{ Auth::user()->profile_image ? asset('storage/admins/' . Auth::user()->profile_image) : asset('images/default-avatar.png') }}"
                         class="img-circle elevation-2" width="40" height="40" alt="Profile">
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-3 text-center">
                    <h5 class="mb-1 text-dark"><strong>{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</strong></h5>
                    <small class="text-muted">{{ Auth::guard('admin')->user()->email ?? '' }}</small>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('admin.profile.edit') }}" class="dropdown-item">
                        <i class="fas fa-user-cog mr-2"></i> Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('admin.logout') }}" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </div>
            </li>
        </ul>
    </nav>
    <!-- /.navbar -->

    <!-- Sidebar -->
    @include('admin.layouts.sidebar')

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <strong>© 2026 MyShop</strong> 
    </footer>
</div>

<!-- Scripts -->
<script src="{{ asset('admin-assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/adminlte.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@yield('customJs')
</body>
</html>
