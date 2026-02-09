<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" id="sidebar-wrapper" style="min-height: 100vh;">
    <!-- Brand -->
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <div class="bg-primary rounded p-2 me-2">
            <i class="fas fa-boxes fa-lg text-white"></i>
        </div>
        <span class="fs-4 fw-bold">{{ config('app.name', 'Inventory') }}</span>
    </a>
    <hr>
    
    <!-- Navigation -->
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item mb-1">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active bg-primary' : 'text-white' }}" aria-current="page">
                <i class="fas fa-tachometer-alt me-2" style="width: 20px;"></i>
                Dashboard
            </a>
        </li>
        <li class="nav-item mb-1">
             <div class="text-white-50 small text-uppercase fw-bold mt-2 mb-1 ms-3" style="font-size: 0.75rem;">Master Data</div>
        </li>
        <li class="nav-item mb-1">
            <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active bg-primary' : 'text-white' }}">
                <i class="fas fa-box-open me-2" style="width: 20px;"></i>
                Products
            </a>
        </li>
        <li class="nav-item mb-1">
            <a href="{{ route('suppliers.index') }}" class="nav-link {{ request()->routeIs('suppliers.*') ? 'active bg-primary' : 'text-white' }}">
                <i class="fas fa-truck me-2" style="width: 20px;"></i>
                Suppliers
            </a>
        </li>
        <li class="nav-item mb-1">
             <div class="text-white-50 small text-uppercase fw-bold mt-2 mb-1 ms-3" style="font-size: 0.75rem;">Inventory</div>
        </li>
        <li class="nav-item mb-1">
            <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active bg-primary' : 'text-white' }}">
                <i class="fas fa-exchange-alt me-2" style="width: 20px;"></i>
                Transactions
            </a>
        </li>
    </ul>
    <hr>
    
    <!-- User Profile Dropdown -->
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle px-2 py-1 rounded hover-bg-light" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D6EFD&color=fff" alt="" width="32" height="32" class="rounded-circle me-2">
            <strong>{{ Auth::user()->name }}</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">Sign out</button>
                </form>
            </li>
        </ul>
    </div>
</div>

<style>
    .nav-link.text-white:hover {
        background-color: rgba(255, 255, 255, 0.1);
    }
</style>
