@extends('layouts.frontend.app')

@section('content')

<style>
    .orders-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .orders-header {
        padding: 20px;
        border-bottom: 1px solid #eee;
    }

    .orders-header h4 {
        margin: 0;
        font-weight: 600;
    }

    .orders-table {
        width: 100%;
    }

    .orders-table th {
        background: #111;
        color: #fff;
        padding: 15px;
        font-weight: 600;
        white-space: nowrap;
    }

    .orders-table td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f1f1;
    }

    .orders-table tbody tr:hover {
        background: #fafafa;
    }

    .order-number {
        font-weight: 700;
        color: #0d6efd;
    }

    .amount {
        font-weight: 600;
        color: #198754;
    }

    .status-badge {
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
    }

    .sidebar-card {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 3px 15px rgba(0,0,0,.08);
    }

    .my-account-nav {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .my-account-nav li {
        margin-bottom: 10px;
    }

    .my-account-nav-item {
        display: block;
        width: 100%;
        padding: 12px 15px;
        border-radius: 10px;
        text-decoration: none;
        color: #333;
        font-weight: 500;
        transition: .3s;
        border: 1px solid #eee;
    }

    .my-account-nav-item:hover {
        background: #f8f9fa;
        color: #000;
    }

    .my-account-nav-item.active {
        background: #111;
        color: #fff;
        border-color: #111;
    }

    .view-btn {
        padding: 8px 18px;
        border-radius: 8px;
        text-decoration: none;
        background: #111;
        color: #fff;
        display: inline-block;
        transition: .3s;
    }

    .view-btn:hover {
        background: #333;
        color: #fff;
    }

    .empty-orders {
        padding: 60px 20px;
        text-align: center;
    }

    .empty-orders i {
        font-size: 60px;
        color: #ccc;
        margin-bottom: 15px;
    }

    @media(max-width:991px){
        .orders-table{
            min-width:1000px;
        }
    }
</style>

<div class="tf-page-title">
    <div class="container-full">
        <div class="heading text-center">
            My Orders
        </div>
    </div>
</div>

<section class="flat-spacing-11">
    <div class="container">

        <div class="row">

            <!-- Sidebar -->
            <div class="col-lg-3">

                <div class="sidebar-card">

                    <ul class="my-account-nav">

                        <li>
                            <a href="{{ route('my.account') }}"
                                class="my-account-nav-item">
                                Dashboard
                            </a>
                        </li>

                        <li>
                            <span class="my-account-nav-item active">
                                Orders
                            </span>
                        </li>

                        <li>
                            <a href="{{ route('my.account.wishlist') }}"
                                class="my-account-nav-item">
                                Wishlist
                            </a>
                        </li>

                        <li>

                            <form action="{{ route('admin.logout') }}"
                                method="POST">

                                @csrf

                                <button type="submit"
                                    class="my-account-nav-item w-100 text-start bg-transparent">

                                    Logout

                                </button>

                            </form>

                        </li>

                    </ul>

                </div>

            </div>

            <!-- Orders Content -->
            <div class="col-lg-9">

                <div class="orders-card">

                    <div class="orders-header d-flex justify-content-between align-items-center">

                        <h4>
                            My Orders
                        </h4>

                        <span class="badge bg-success">
                            {{ $orders->count() }} Orders
                        </span>

                    </div>

                    <div class="table-responsive">

                        <table class="orders-table">

                            <thead>

                                <tr>

                                    <th>Order No</th>
                                    <th>Date</th>
                                    <th>Order Status</th>
                                    <th>Payment Method</th>
                                    <th>Payment Status</th>
                                    <th>Total Amount</th>
                                    <th>Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($orders as $order)

                                <tr>

                                    <td>

                                        <span class="order-number">

                                            #{{ $order->order_number }}

                                        </span>

                                    </td>

                                    <td>

                                        {{ $order->created_at->format('d M Y') }}

                                    </td>

                                    <td>

                                        @if($order->status == 'pending')

                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>

                                        @elseif($order->status == 'processing')

                                            <span class="badge bg-info text-dark">
                                                Processing
                                            </span>

                                        @elseif($order->status == 'shipped')

                                            <span class="badge bg-primary">
                                                Shipped
                                            </span>

                                        @elseif($order->status == 'out_for_delivery')

                                            <span class="badge bg-secondary">
                                                Out For Delivery
                                            </span>

                                        @elseif($order->status == 'delivered')

                                            <span class="badge bg-success">
                                                Delivered
                                            </span>

                                        @elseif($order->status == 'cancelled')

                                            <span class="badge bg-danger">
                                                Cancelled
                                            </span>

                                        @else

                                            <span class="badge bg-dark">
                                                {{ ucfirst($order->status) }}
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        @if($order->payment_method == 'cod')

                                            Cash On Delivery

                                        @elseif($order->payment_method == 'razorpay')

                                            Razorpay

                                        @else

                                            {{ ucfirst($order->payment_method ?? 'N/A') }}

                                        @endif

                                    </td>

                                    <td>

                                        @if($order->payment_status == 'paid')

                                            <span class="badge bg-success">
                                                Paid
                                            </span>

                                        @elseif($order->payment_status == 'pending')

                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>

                                        @elseif($order->payment_status == 'failed')

                                            <span class="badge bg-danger">
                                                Failed
                                            </span>

                                        @else

                                            <span class="badge bg-secondary">
                                                {{ ucfirst($order->payment_status ?? 'Pending') }}
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <span class="amount">

                                            ₹{{ number_format($order->total_amount,2) }}

                                        </span>

                                        <br>

                                        <small class="text-muted">

                                            {{ $order->items->sum('quantity') }} Items

                                        </small>

                                    </td>

                                    <td>

                                        <a href="{{ route('my.account.orders.details', $order->id) }}"
                                            class="view-btn">

                                            View Details

                                        </a>

                                    </td>

                                </tr>

                                @empty

                                <tr>

                                    <td colspan="7">

                                        <div class="empty-orders">

                                            <i class="fa fa-shopping-bag"></i>

                                            <h5 class="text-muted">

                                                No Orders Found

                                            </h5>

                                            <p class="text-muted">

                                                You haven't placed any orders yet.

                                            </p>

                                        </div>

                                    </td>

                                </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<div class="btn-sidebar-account">
    <button data-bs-toggle="offcanvas"
        data-bs-target="#mbAccount"
        aria-controls="offcanvas">

        <i class="icon icon-sidebar-2"></i>

    </button>
</div>

@endsection