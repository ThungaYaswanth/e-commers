@extends('layouts.backend.app')

@section('content')

<style>
    .admin-content {
        padding: 30px;
    }

    .card {
        border-radius: 15px;
        overflow: hidden;
        border: none;
    }

    .card-header {
        padding: 18px 25px;
    }

    .table th,
    .table td {
        vertical-align: middle;
        white-space: nowrap;
    }

    .table tbody tr:hover {
        background: #f8f9fa;
        transition: .3s;
    }

    .badge {
        font-size: 12px;
        padding: 7px 12px;
    }

    .form-select-sm {
        min-width: 150px;
    }

    .order-number {
        font-weight: 600;
        color: #0d6efd;
    }

    .customer-name {
        font-weight: 600;
    }

    .amount {
        font-weight: 700;
        color: #198754;
    }

    .payment-id {
        font-size: 12px;
        word-break: break-all;
    }

    .btn-update {
        white-space: nowrap;
    }

    .table-responsive {
        overflow-x: auto;
    }
</style>

<div class="admin-content">

    <div class="container-fluid">

        <div class="card shadow">

            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

                <div>

                    <h3 class="mb-0">
                        <i class="fa fa-shopping-bag me-2"></i>
                        Orders Management
                    </h3>

                    <small class="text-light">
                        Manage and track customer orders
                    </small>

                </div>

                <span class="badge bg-success fs-6">
                    Total Orders: {{ $orders->count() }}
                </span>

            </div>

            <div class="card-body">

            

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>ID</th>
                                <th>Order No</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Total Amount</th>
                                <th>Payment Method</th>
                                <th>Payment Status</th>
                                <th>Razorpay Payment ID</th>
                                <th>Order Status</th>
                                <th width="320">Update Status</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($orders as $order)

                            <tr>

                                <td>

                                    <strong>#{{ $order->id }}</strong>

                                </td>

                                <td>

                                    <span class="order-number">

                                        {{ $order->order_number }}

                                    </span>

                                </td>

                                <td>

                                    <div class="customer-name">

                                        {{ $order->first_name }}
                                        {{ $order->last_name }}

                                    </div>

                                </td>

                                <td>

                                    {{ $order->phone }}

                                </td>

                                <td>

                                    <span class="amount">

                                        ₹{{ number_format($order->total_amount, 2) }}

                                    </span>

                                </td>

                                <td>

                                    @if($order->payment_method == 'razorpay')

                                        <span class="badge bg-primary">

                                            Razorpay

                                        </span>

                                    @else

                                        <span class="badge bg-secondary">

                                            Cash On Delivery

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if($order->payment_status == 'paid')

                                        <span class="badge bg-success">

                                            Paid

                                        </span>

                                    @elseif($order->payment_status == 'unpaid')

                                        <span class="badge bg-danger">

                                            Unpaid

                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">

                                            Pending

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if($order->razorpay_payment_id)

                                        <span class="payment-id text-success fw-bold">

                                            {{ $order->razorpay_payment_id }}

                                        </span>

                                    @else

                                        <span class="text-muted">

                                            N/A

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    @if($order->status == 'pending')

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    @elseif($order->status == 'processing')

                                        <span class="badge bg-info">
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

                                    @endif

                                </td>

                                <td>

                                    <form action="{{ route('admin.orders.status', $order->id) }}"
                                          method="POST"
                                          class="d-flex gap-2">

                                        @csrf

                                        <select name="status"
                                                class="form-select form-select-sm">

                                            <option value="pending"
                                                {{ $order->status == 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="processing"
                                                {{ $order->status == 'processing' ? 'selected' : '' }}>
                                                Processing
                                            </option>

                                            <option value="shipped"
                                                {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                                Shipped
                                            </option>

                                            <option value="out_for_delivery"
                                                {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>
                                                Out For Delivery
                                            </option>

                                            <option value="delivered"
                                                {{ $order->status == 'delivered' ? 'selected' : '' }}>
                                                Delivered
                                            </option>

                                            <option value="cancelled"
                                                {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                                Cancelled
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="btn btn-primary btn-sm btn-update">

                                            <i class="fa fa-save me-1"></i>
                                            Update

                                        </button>

                                    </form>

                                </td>

                            </tr>

                            @empty

                            <tr>

                                <td colspan="10"
                                    class="text-center py-5">

                                    <i class="fa fa-shopping-cart fa-3x text-muted mb-3"></i>

                                    <h5 class="text-muted">

                                        No Orders Found

                                    </h5>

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

@endsection