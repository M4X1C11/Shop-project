<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
       

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('shop') ? 'active' : '' }}" href="{{ url('/shop') }}">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>
                </li>
                  <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/add-product') ? 'active' : '' }}" href="{{ url('/admin/add-product') }}">Add Product</a>
                </li>
                  <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/products') ? 'active' : '' }}" href="{{ url('admin/products') }}">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('admin/all-contacts') ? 'active' : '' }}" href="{{ url('admin/all-contacts') }}">All Contacts</a>
                </li>
                  <li class="nav-item">
                    <a class="nav-link {{ Request::is('cart') ? 'active' : '' }}" href="{{ url('/cart') }}">Cart</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
