<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Prasetya Rent Car')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #1a3c5e;
            --secondary-color: #f5a623;
            --light-bg: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #152f48;
            border-color: #152f48;
        }
        
        .btn-warning {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: white;
        }
        
        .btn-warning:hover {
            background-color: #d9901f;
            border-color: #d9901f;
            color: white;
        }
        
        .text-primary {
            color: var(--primary-color) !important;
        }
        
        .bg-primary {
            background-color: var(--primary-color) !important;
        }
        
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        
        footer {
            background-color: var(--primary-color);
            color: white;
        }
        
        .card {
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,.2);
        }

        /* Custom Red Navbar (Movus style) */
        .custom-navbar-container {
            position: sticky;
            top: 0;
            z-index: 1030;
            padding-top: 15px;
            padding-bottom: 5px;
            background-color: transparent;
        }
        
        .navbar-custom {
            background: linear-gradient(135deg, #e30613 0%, #d90412 100%) !important;
            border-radius: 50px;
            padding: 10px 24px !important;
            box-shadow: 0 8px 20px rgba(227, 6, 19, 0.15);
            transition: all 0.3s ease;
        }
        
        .navbar-custom .navbar-brand {
            color: #ffffff !important;
            font-weight: 700;
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 8px;
            line-height: 1;
            white-space: nowrap;
        }

        .navbar-custom .navbar-logo-img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 50%;
            background: #ffffff;
            padding: 3px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
            flex-shrink: 0;
        }
        
        .navbar-custom .navbar-brand i {
            color: #ffffff !important;
            display: flex;
            align-items: center;
            line-height: 1;
        }
        
        .navbar-custom .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 16px !important;
            border-radius: 30px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }
        
        .navbar-custom .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff !important;
        }
        
        .navbar-custom .nav-item .active {
            background-color: rgba(0, 0, 0, 0.2) !important;
            font-weight: 600;
        }
        
        /* White Pill Button for 'Daftar' */
        .navbar-custom .btn-daftar-pill {
            background-color: #ffffff !important;
            color: #e30613 !important;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            padding: 8px 24px !important;
            border-radius: 30px;
            border: none;
            transition: all 0.2s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-decoration: none;
            white-space: nowrap;
        }
        
        .navbar-custom .btn-daftar-pill:hover {
            background-color: #f8f9fa !important;
            transform: translateY(-1px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            color: #e30613 !important;
        }
        
        /* Dropdown custom styling */
        .navbar-custom .dropdown-menu {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            margin-top: 10px;
            padding: 8px;
        }
        
        .navbar-custom .dropdown-item {
            border-radius: 10px;
            padding: 8px 16px;
            color: #333;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .navbar-custom .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #e30613;
        }
        
        .navbar-custom .dropdown-item.text-danger:hover {
            background-color: #fff5f5;
            color: #dc3545 !important;
        }

        /* Hamburger button icon */
        .navbar-custom .navbar-toggler {
            border: none;
            padding: 5px;
        }
        .navbar-custom .navbar-toggler:focus {
            box-shadow: none;
        }
        .navbar-custom .navbar-toggler-icon {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        @media (min-width: 992px) {
            .navbar-custom .container-fluid {
                column-gap: 18px;
                flex-wrap: nowrap;
            }

            .navbar-custom .navbar-collapse {
                min-width: 0;
            }

            .navbar-custom .navbar-nav {
                flex-wrap: nowrap;
            }

            .navbar-custom .nav-link {
                padding: 8px 12px !important;
                font-size: .9rem;
            }
        }

        @media (min-width: 992px) and (max-width: 1199.98px) {
            .navbar-custom {
                padding: 9px 16px !important;
            }

            .navbar-custom .navbar-brand {
                font-size: 1.08rem;
                gap: 7px;
            }

            .navbar-custom .navbar-logo-img {
                width: 42px;
                height: 42px;
            }

            .navbar-custom .nav-link {
                padding: 7px 8px !important;
                font-size: .8rem;
            }

            .navbar-custom .btn-daftar-pill {
                padding: 7px 14px !important;
                font-size: .78rem;
            }
        }

        @media (max-width: 991.98px) {
            .custom-navbar-container {
                padding: 6px 10px 0;
            }

            .navbar-custom {
                border-radius: 28px;
                padding: 8px 12px 10px !important;
                box-shadow: 0 10px 24px rgba(227, 6, 19, .22);
            }

            .navbar-custom .navbar-brand {
                font-size: .86rem;
                gap: 7px;
            }

            .navbar-custom .navbar-logo-img {
                width: 32px;
                height: 32px;
                padding: 2px;
            }

            .navbar-custom .navbar-toggler {
                padding: 3px 5px;
            }

            .navbar-custom .navbar-toggler-icon {
                width: 1.35rem;
                height: 1.35rem;
            }

            .navbar-custom .navbar-collapse {
                margin-top: 10px;
                padding-top: 8px;
                border-top: 1px solid rgba(255, 255, 255, .2);
            }

            .navbar-custom .navbar-nav {
                align-items: stretch !important;
                gap: 2px;
            }

            .navbar-custom .nav-link {
                width: 100%;
                padding: 10px 12px !important;
                border-radius: 12px;
                font-size: .88rem;
                justify-content: flex-start;
            }

            .navbar-custom .nav-link i {
                display: inline-block !important;
                width: 20px;
                text-align: center;
                margin-right: 7px;
            }

            .navbar-custom .nav-item .active {
                background: rgba(0, 0, 0, .22) !important;
            }

            .navbar-custom .btn-daftar-pill,
            .navbar-custom .dropdown {
                width: 100%;
                margin-left: 0 !important;
                margin-top: 4px;
            }

            .navbar-custom .btn-daftar-pill {
                justify-content: center;
            }

        }

        /* Fix Giant SVG Arrows in Pagination */
        .pagination svg, nav svg {
            width: 1rem !important;
            height: 1rem !important;
            max-width: 16px !important;
            max-height: 16px !important;
            display: inline-block !important;
            vertical-align: middle;
        }
        .pagination .page-item .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <div class="container custom-navbar-container">
        <nav class="navbar navbar-expand-lg navbar-custom">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <img src="{{ asset('favicon.ico') }}" alt="Logo Prasetya Rent Car" class="navbar-logo-img">
                    <span>Prasetya Rent Car</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="bi bi-house-door d-lg-none"></i> Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('cars.*') ? 'active' : '' }}" href="{{ route('cars.index') }}"><i class="bi bi-grid-fill d-lg-none"></i> Katalog Armada</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}"><i class="bi bi-info-circle d-lg-none"></i> Tentang Kami</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}"><i class="bi bi-telephone-fill d-lg-none"></i> Kontak & Lokasi</a>
                        </li>
                        
                        @guest
                            <li class="nav-item ms-lg-2">
                                <a class="nav-link" href="{{ route('login') }}">
                                    <i class="bi bi-box-arrow-in-right"></i> Masuk
                                </a>
                            </li>
                            <li class="nav-item ms-lg-2">
                                <a class="btn-daftar-pill" href="{{ route('register') }}">
                                    Daftar <i class="bi bi-chevron-right small"></i>
                                </a>
                            </li>
                        @else
                            <li class="nav-item dropdown ms-lg-2">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    @if(Auth::user()->isAdmin())
                                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2"></i> Dashboard Admin
                                        </a></li>
                                    @elseif(Auth::user()->isCustomer())
                                        <li><a class="dropdown-item" href="{{ route('customer.dashboard') }}">
                                            <i class="bi bi-speedometer2"></i> Dashboard Saya
                                        </a></li>
                                    @elseif(Auth::user()->isDriver())
                                        <li><a class="dropdown-item" href="{{ route('driver.dashboard') }}">
                                            <i class="bi bi-speedometer2"></i> Dashboard Driver
                                        </a></li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-box-arrow-right"></i> Keluar
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @endguest

                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <!-- Alert Messages -->
    @if(!request()->routeIs('password.*'))
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-0" role="alert">
                <div class="container py-2">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show m-0" role="alert">
                <div class="container py-2">
                    <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5><i class="bi bi-car-front-fill text-warning"></i> Prasetya Rent Car</h5>
                    <p class="text-white-50">Layanan rental mobil terpercaya dengan armada lengkap dan harga terjangkau.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Menu</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li><a href="{{ route('cars.index') }}" class="text-white-50 text-decoration-none">Katalog Mobil</a></li>
                        <li><a href="{{ route('about') }}" class="text-white-50 text-decoration-none">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="text-white-50 text-decoration-none">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Hubungi Kami</h5>
                    <ul class="list-unstyled text-white-50">
                        <li><i class="bi bi-telephone-fill"></i> +62 812-1309-2043</li>
                        <li><i class="bi bi-envelope-fill"></i> info@prasetyarentcar.com</li>
                        <li><i class="bi bi-geo-alt-fill"></i> Jl. Simpang 5, Pd. Petir, Kec. Bojongsari, Kota Depok, Jawa Barat 16517</li>
                    </ul>
                </div>
            </div>
            <hr class="bg-white">
            <div class="text-center text-white-50">
                <p class="mb-0">&copy; {{ date('Y') }} Prasetya Rent Car. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    @yield('scripts')
</body>
</html>
