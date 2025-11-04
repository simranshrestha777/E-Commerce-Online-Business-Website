<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Customer Dashboard')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('admin-assets/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="{{ asset('admin-assets/dist/css/adminlte.min.css') }}">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fb;
        }

        /* Navbar */
        .main-header {
            background: linear-gradient(90deg, #a7c7e7, #f8bbd0);
            border-bottom: 2px solid #d0e1f9;
        }
        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: 500;
        }
        .navbar-nav .nav-link:hover {
            color: #37474f !important;
        }

        /* Sidebar */
        .main-sidebar {
            background: linear-gradient(180deg, #e3f2fd, #fce4ec);
            color: #37474f;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }
        .brand-link {
            background: linear-gradient(90deg, #90caf9, #f48fb1);
            border-bottom: none;
        }
        .brand-text {
            font-weight: 700;
            color: white !important;
        }
        .nav-sidebar .nav-link {
            color: #546e7a;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .nav-sidebar .nav-link.active,
        .nav-sidebar .nav-link:hover {
            background: linear-gradient(90deg, #a7c7e7, #f8bbd0);
            color: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .nav-sidebar .nav-icon {
            color: #82b1ff;
        }

        /* Profile Image */
        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #f8bbd0;
        }

        .product-image {
            width: 100%;
            height: 250px; /* fixed frame height */
            object-fit: contain;
            background-color: #fff;
            padding: 5px;
            border-radius: 8px;
        }

        /* Content */
        .content-wrapper {
            background-color: #ffffff;
            padding: 25px;
            min-height: calc(100vh - 100px);
            border-top-left-radius: 20px;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.05);
        }

        footer.main-footer {
            background-color: #f1f3f6;
            border-top: 1px solid #dee2e6;
            padding: 12px 0;
            color: #546e7a;
            font-size: 14px;
        }

        /* Buttons & Cards */
        .btn-primary {
            background: linear-gradient(90deg, #a7c7e7, #f8bbd0);
            border: none;
            color: #fff;
            transition: 0.3s;
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            border: none;
        }
        .card:hover {
            transform: translateY(-3px);
        }

        .wrapper {
            display: flex;
            flex-direction: row;
        }
        .main-sidebar {
            width: 240px;
            flex-shrink: 0;
            height: 100vh;
            position: fixed;
        }
        .content-wrapper {
            margin-left: 240px;
            width: calc(100% - 240px);
        }

        @media (max-width: 991px) {
            .main-sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }
            .content-wrapper {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>

<body class="hold-transition layout-fixed">

<div class="wrapper">

    <!-- Sidebar -->
    <aside class="main-sidebar elevation-4">
        <a href="{{ route('customer.home') }}" class="brand-link text-center">
            <img src="{{ asset('admin-assets/img/AdminLTELogo.png') }}" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.8">
            <span class="brand-text font-weight-bold">MyShop</span>
        </a>

        <div class="sidebar mt-3">
            <nav>
                <ul class="nav nav-pills nav-sidebar flex-column" data-accordion="false">
                    <li class="nav-item">
                        <a href="{{ route('customer.home') }}" class="nav-link {{ request()->routeIs('customer.home') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-home"></i><p>Home</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('customer.account') }}" class="nav-link {{ request()->routeIs('customer.account') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user"></i><p>My Account</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('customer.categories.index') }}" class="nav-link {{ request()->routeIs('customer.categories.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-list"></i><p>Categories</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('customer.products.index') }}" class="nav-link {{ request()->routeIs('customer.products.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-box"></i><p>Products</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('customer.orders') }}" class="nav-link {{ request()->routeIs('customer.orders') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-shopping-bag"></i><p>My Orders</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('customer.cart.index') }}" class="nav-link {{ request()->routeIs('customer.cart.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-shopping-cart"></i><p>My Cart</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="content-wrapper">
        <!-- Navbar with search + profile -->
        <nav class="navbar navbar-expand navbar-light mb-3 shadow-sm rounded" style="background: linear-gradient(90deg, #a7c7e7, #f8bbd0);">
            <div class="container-fluid d-flex justify-content-between">

                <!-- Search -->
                <form class="d-flex w-50" role="search" action="{{ route('customer.search') }}" method="GET">
                    <input class="form-control me-2" 
                           type="search" 
                           name="query" 
                           placeholder="Search products..." 
                           aria-label="Search"
                           value="{{ request('query') }}">
                    <button class="btn btn-outline-light" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <!-- Profile Dropdown -->
                @auth
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link p-0" data-toggle="dropdown" href="#">
                            <img src="{{ Auth::user()->profile_image 
            ? asset('storage/' . Auth::user()->profile_image) 
            : asset('storage/customer/default.jpg') }}" 
            class="profile-img" 
            alt="Profile">

                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow">
                            <a href="{{ route('customer.account') }}" class="dropdown-item">
                                <i class="fas fa-user mr-2"></i> My Account
                            </a>
                            <a href="{{ route('customer.orders') }}" class="dropdown-item">
                                <i class="fas fa-history mr-2"></i> Order History
                            </a>
                            <a href="{{ route('customer.cart.index') }}" class="dropdown-item">
                                <i class="fas fa-shopping-cart mr-2"></i> My Cart
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('customer.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
                @endauth
            </div>
        </nav>

        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>

        <footer class="main-footer text-center mt-4">
            &copy; {{ date('Y') }} <strong>MyShop</strong>
        </footer>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('admin-assets/dist/js/adminlte.min.js') }}"></script>
@yield('customJs')
</body>
</html>
