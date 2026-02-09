<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/2897/2897785.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- FontAwesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
            .hero-section {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 100px 0;
            }
            .feature-icon {
                font-size: 2.5rem;
                color: #764ba2;
                margin-bottom: 20px;
            }
        </style>
    </head>
    <body>
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">Inventory System</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        @if (Route::has('login'))
                            @auth
                                <li class="nav-item">
                                    <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Log in</a>
                                </li>
                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                                    </li>
                                @endif
                            @endauth
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <header class="hero-section text-center">
            <div class="container">
                <h1 class="display-4 fw-bold mb-4">Manage Your Inventory Efficiently</h1>
                <p class="lead mb-5">Track stock, manage suppliers, and monitor transactions with our professional inventory management system.</p>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-light btn-lg px-5 fw-bold">Go to Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light btn-lg px-5 fw-bold">Get Started</a>
                    @endauth
                @endif
            </div>
        </header>

        <!-- Features Section -->
        <section class="py-5">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <i class="fas fa-boxes feature-icon"></i>
                                <h5 class="card-title fw-bold">Stock Tracking</h5>
                                <p class="card-text">Real-time updates on your product stock levels and low stock alerts.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <!-- Logo -->
                                <div class="d-flex align-items-center mb-4 mb-md-0 justify-content-center">
                                    <div class="bg-primary text-white rounded p-2 me-3">
                                        <i class="fas fa-boxes fa-2x"></i>
                                    </div>
                                    <h1 class="h3 fw-bold mb-0 text-dark d-none">Inventory System</h1>
                                </div>
                                <i class="fas fa-truck feature-icon"></i>
                                <h5 class="card-title fw-bold">Supplier Management</h5>
                                <p class="card-text">Easily manage your suppliers and purchase orders in one place.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 border-0 shadow-sm p-4">
                            <div class="card-body">
                                <i class="fas fa-chart-line feature-icon"></i>
                                <h5 class="card-title fw-bold">Reporting</h5>
                                <p class="card-text">Generate detailed reports on inventory valuation and movement.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-dark text-white py-4 text-center">
            <div class="container">
                <p class="mb-0">&copy; {{ date('Y') }} Inventory System. All rights reserved.</p>
            </div>
        </footer>

        <!-- Bootstrap 5 JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
