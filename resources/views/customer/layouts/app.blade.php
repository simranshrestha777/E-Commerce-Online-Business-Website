<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Shop :: Customer Panel</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('admin-assets/plugins/fontawesome-free/css/all.min.css') }}">
    
    <!-- Bootstrap / AdminLTE -->
    <link rel="stylesheet" href="{{ asset('admin-assets/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin-assets/css/custom.css') }}">

    <style>
        /* Custom styles for customer layout */
        .navbar-brand {
            font-weight: bold;
            font-size: 1.2rem;
        }
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }
        .profile-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        footer.main-footer {
            background: #f4f6f9;
            padding: 15px 0;
            margin-top: 20px;
        }
    </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand-md navbar-light navbar-white shadow-sm">
        <div class="container">
            <a href="{{ route('customer.home') }}" class="navbar-brand">
                <span class="brand-text">Laravel Shop</span>
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <!-- Left links -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="{{ route('customer.home') }}" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('customer.cart.index') }}" class="nav-link">Cart</a>
                    </li>
                </ul>

                <!-- Right links -->
                <ul class="navbar-nav ml-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                             <img src="{{ asset('admin-assets/img/avatar5.png') }}" alt="Profile" class="profile-img">
                            </a>
                            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                                <h5 class="dropdown-header">{{ auth()->user()->name }}</h5>
                                <p class="dropdown-item-text mb-0">{{ auth()->user()->email }}</p>
                                <div class="dropdown-divider"></div>
                                <a href="{{ route('customer.account') }}" class="dropdown-item">
                                    <i class="fas fa-user-cog mr-2"></i> Settings
                                </a>
                                
                                <a href="{{ route('customer.orders') }}" class="dropdown-item">
                                  <i class="fas fa-shopping-bag mr-2"></i> My Orders
                                </a>
                        
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('customer.logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('customer.login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('customer.register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <!-- /.navbar -->

    <!-- Main Content -->
    <div class="content-wrapper">
        <div class="content">
            <div class="container-fluid mt-4">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="main-footer text-center">
        <strong>&copy; {{ date('Y') }} Laravel Shop. All rights reserved.</strong>
    </footer>
</div>
<!-- ./wrapper -->

<!-- Scripts -->
<script src="{{ asset('admin-assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin-assets/js/adminlte.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@yield('customJs')
</body>
</html>
