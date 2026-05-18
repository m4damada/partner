<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kalkulasi Kaca Film')</title>
    
    {{-- CSS Framework & Libraries --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    {{-- CSS Kustom --}}
    <style>
        body { 
            background-color: #f4f7f6;
            padding-top: 70px;
        }
        
        .navbar-nav .nav-link {
            font-weight: 500;
            color: #555;
            transition: color 0.3s ease;
        }
        .navbar-nav .nav-link:hover, .navbar-nav .nav-link.active {
            color: #0d6efd;
        }
        .navbar-brand img {
            max-height: 20px;
            width: auto;
        }
        .dropdown-item i {
            width: 25px;
        }

        .calculator-container {
            background-color: white; padding: 2rem; border-radius: 0.5rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05);
        }
        .summary {
            background-color: #e9ecef; padding: 1.5rem; border-radius: 0.5rem;
        }
        @media print {
            .navbar, .col-md-7, #print-button, .summary h4 , h2{
                display: none !important;
            }
            .col-md-5.summary {
                width: 100% !important; max-width: 320px !important; margin: 0 auto !important; float: none !important;
            }
            .summary {
                box-shadow: none !important; border: 1px solid #ccc !important;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('pilihan.navigasi') }}">
                <img src="{{ asset('storage/logo.png') }}" alt="logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('calculator.index') }}">
                            <i class="bi bi-calculator me-1"></i>Kalkulasi
                        </a>
                    </li>

                    @if (auth()->user()->role == 'Administrator')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                           <i class="bi bi-stack me-1"></i>Data Master
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('master.car-brands.index') }}"><i class="bi bi-tag-fill"></i>Merek Mobil</a></li>
                            <li><a class="dropdown-item" href="{{ route('master.car-models.index') }}"><i class="bi bi-car-front-fill"></i>Tipe Mobil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('master.film-brands.index') }}"><i class="bi bi-shield-shaded"></i>Merek Kaca Film</a></li>
                            <li><a class="dropdown-item" href="{{ route('master.film-products.index') }}"><i class="bi bi-film"></i>Produk Kaca Film</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('master.prices.index') }}"><i class="bi bi-tags-fill"></i>Data Harga</a></li>
                        </ul>
                    </li>
                    @endif
                    

                    <!-- Garis pemisah vertikal -->
                    <li class="nav-item d-none d-lg-block">
                        <span class="nav-link text-muted">|</span>
                    </li>

                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                {{-- Form Logout yang disembunyikan --}}
                                <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                                    @csrf
                                </form>

                                {{-- Link Logout yang akan men-submit form --}}
                                @if (auth()->user()->role == 'Administrator')
                                <a class="dropdown-item" href="{{ route('data-pendaftaran') }}">
                                    <i class="bi bi-database"></i> Warranty
                                </a>
                                @elseif (auth()->user()->role == 'Dealer')
                                <a class="dropdown-item" href="{{ route('dealer') }}">
                                    <i class="bi bi-database"></i> Warranty
                                </a>
                                @endif
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right"></i> {{ __('Log Out') }}
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        @yield('content')
    </main>

    {{-- Aset JQuery dan Select2 --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    @stack('scripts')
</body>
</html>