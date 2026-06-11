<div class="sidebar">

    <h2 class="text-white text-center py-4">
        Admin Panel
    </h2>

    <a href="{{ route('dashboard') }}">
        <i class="fas fa-gauge"></i> Dashboard
    </a>

    <a href="{{ route('categories.index') }}">
        <i class="fas fa-tags"></i> Categories
    </a>

    <a href="{{ route('products.index') }}">
        <i class="fas fa-box"></i> Products
    </a>

    <a href="{{ route('admin.orders') }}">
        <i class="fas fa-cart-shopping"></i> Orders
    </a>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="btn text-white ms-3 mt-3">
            <i class="fas fa-right-from-bracket"></i> Logout
        </button>
    </form>

</div>