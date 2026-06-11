@extends('layouts.frontend.app')

@section('content')

<div class="tf-page-title">
    <div class="container-full">
        <div class="heading text-center">Secure Checkout</div>
    </div>
</div>

<section class="flat-spacing-11">
    <div class="container">

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @php
        $cart = \App\Models\Cart::getCurrent();
        $cartItems = $cart->items ?? collect();
        $subtotal = 0;
        @endphp

        @if($cartItems->isEmpty())

        <div class="alert alert-warning text-center py-4">
            <h5>Your cart is empty</h5>
            <a href="{{ url('/') }}" class="btn btn-dark mt-2">Continue Shopping</a>
        </div>

        @else

        <div class="row g-4">

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">

                    <div class="bg-primary text-white p-3">
                        <strong>DELIVERY ADDRESS</strong>
                    </div>

                    <div class="p-3">

                        @forelse($addresses as $address)

                        <div class="border-bottom py-3">
                            <div class="d-flex justify-content-between align-items-start">

                                <label class="d-flex gap-3 w-100">
                                    <input type="radio"
                                        name="selected_address"
                                        value="{{ $address->id }}"
                                        {{ $loop->first ? 'checked' : '' }}
                                        onchange="selectAddress({{ $address->id }})">

                                    <div>
                                        <strong>{{ $address->name }}</strong>

                                        <span class="badge bg-light text-dark mx-2">
                                            {{ $address->type }}
                                        </span>

                                        <strong>{{ $address->phone }}</strong>

                                        <p class="mb-1 mt-2">
                                            <strong>Email:</strong> {{ $address->email }}
                                        </p>

                                        <p class="mb-2">
                                            {{ $address->address }},
                                            {{ $address->city }},
                                            {{ $address->state }}
                                            - <strong>{{ $address->pincode }}</strong>
                                        </p>

                                        <button type="button"
                                            class="btn btn-warning text-white px-5"
                                            onclick="selectAddress({{ $address->id }})">
                                            DELIVER HERE
                                        </button>
                                    </div>
                                </label>

                                <div class="d-flex gap-2">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        onclick="toggleEditAddress({{ $address->id }})">
                                        EDIT
                                    </button>

                                    <form action="{{ route('address.delete', $address->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this address?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            DELETE
                                        </button>
                                    </form>
                                </div>

                            </div>

                            <div id="editAddress{{ $address->id }}" style="display:none;" class="mt-3">

                                <form action="{{ route('address.update', $address->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="row g-3">

                                        <div class="col-md-6">
                                            <input type="text" name="name" class="form-control"
                                                value="{{ $address->name }}" placeholder="Full Name" required>
                                        </div>

                                        <div class="col-md-6">
                                            <input type="email" name="email" class="form-control"
                                                value="{{ $address->email }}" placeholder="Email Address" required>
                                        </div>

                                        <div class="col-md-6">
                                            <input type="text" name="phone" class="form-control"
                                                value="{{ $address->phone }}" placeholder="Phone" required>
                                        </div>

                                        <div class="col-12">
                                            <input type="text" name="address" class="form-control"
                                                value="{{ $address->address }}" placeholder="Full Address" required>
                                        </div>

                                        <div class="col-md-4">
                                            <input type="text" name="city" class="form-control"
                                                value="{{ $address->city }}" placeholder="City" required>
                                        </div>

                                        <div class="col-md-4">
                                            <input type="text" name="state" class="form-control"
                                                value="{{ $address->state }}" placeholder="State">
                                        </div>

                                        <div class="col-md-4">
                                            <input type="text" name="pincode" class="form-control"
                                                value="{{ $address->pincode }}" placeholder="Pincode" required>
                                        </div>

                                        <div class="col-md-6">
                                            <select name="type" class="form-control">
                                                <option value="Home" {{ $address->type == 'Home' ? 'selected' : '' }}>Home</option>
                                                <option value="Office" {{ $address->type == 'Office' ? 'selected' : '' }}>Office</option>
                                                <option value="Other" {{ $address->type == 'Other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-dark px-4">
                                                Update Address
                                            </button>
                                        </div>

                                    </div>
                                </form>

                            </div>
                        </div>

                        @empty
                        <p class="text-muted">No address found. Add new address.</p>
                        @endforelse

                    </div>

                    <div class="p-3 border-top">

                        <button type="button"
                            class="btn btn-link text-decoration-none"
                            onclick="toggleNewAddress()">
                            + Add a new address
                        </button>

                        <div id="newAddressForm"
                            style="{{ $addresses->isEmpty() ? 'display:block;' : 'display:none;' }}"
                            class="mt-3">

                            <form action="{{ route('address.store') }}" method="POST">
                                @csrf

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <input type="text" name="name" class="form-control"
                                            placeholder="Full Name" required>
                                    </div>

                                    <div class="col-md-6">
                                        <input type="email" name="email" class="form-control"
                                            placeholder="Email Address" required>
                                    </div>

                                    <div class="col-md-6">
                                        <input type="text" name="phone" class="form-control"
                                            placeholder="Phone" required>
                                    </div>

                                    <div class="col-12">
                                        <input type="text" name="address" class="form-control"
                                            placeholder="Full Address" required>
                                    </div>

                                    <div class="col-md-4">
                                        <input type="text" name="city" class="form-control"
                                            placeholder="City" required>
                                    </div>

                                    <div class="col-md-4">
                                        <input type="text" name="state" class="form-control"
                                            placeholder="State">
                                    </div>

                                    <div class="col-md-4">
                                        <input type="text" name="pincode" class="form-control"
                                            placeholder="Pincode" required>
                                    </div>

                                    <div class="col-md-6">
                                        <select name="type" class="form-control">
                                            <option value="Home">Home</option>
                                            <option value="Office">Office</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="btn btn-dark px-4">
                                            Save Address
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>

                    </div>

                </div>

                <div class="card border-0 shadow-sm p-3 mt-4">

                    <h5>Customer Message</h5>

                    <textarea
                        name="note"
                        form="placeOrderForm"
                        class="form-control"
                        rows="4"
                        placeholder="Write your message here"></textarea>

                </div>
            </div>

            <div class="col-lg-5">

                <div class="card border-0 shadow-sm p-4 sticky-top" style="top:20px;">

                    <h4 class="mb-4">Order Summary</h4>

                    @foreach($cartItems as $item)

                    @php
                    $lineTotal = $item->price * $item->quantity;
                    $subtotal += $lineTotal;
                    @endphp

                    <div class="d-flex align-items-center justify-content-between mb-3">

                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('storage/'.$item->product->thumbnail) }}"
                                width="60"
                                height="60"
                                style="object-fit:cover;border-radius:8px;">

                            <div>
                                <div class="fw-semibold">
                                    {{ $item->product->name }}
                                </div>

                                <small class="text-muted">
                                    Qty: {{ $item->quantity }}
                                </small>
                            </div>
                        </div>

                        <div class="fw-semibold">
                            ₹{{ number_format($lineTotal, 2) }}
                        </div>

                    </div>

                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <strong>₹{{ number_format($subtotal, 2) }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span class="text-success">Free</span>
                    </div>

                    <div class="d-flex justify-content-between fs-5 mt-3">
                        <strong>Total</strong>
                        <strong class="text-primary">
                            ₹{{ number_format($subtotal, 2) }}
                        </strong>
                    </div>

                    <hr>

                    <form id="placeOrderForm" action="{{ route('place.order') }}" method="POST">
                        @csrf

                        <input type="hidden" name="address_id" id="selectedAddressId">

                        <h6 class="mb-3">Payment Method</h6>

                        <div class="form-check mb-2">
                            <input class="form-check-input"
                                type="radio"
                                name="payment_method"
                                value="cod"
                                checked>
                            <label class="form-check-label">Cash on Delivery</label>
                        </div>


                        <div class="form-check mb-2">
                            <input class="form-check-input"
                                type="radio"
                                name="payment_method"
                                value="razorpay">
                            <label class="form-check-label">Razorpay</label>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input"
                                type="checkbox"
                                required>
                            <label class="form-check-label">
                                I agree to terms & conditions
                            </label>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 py-3">
                            Place Order
                        </button>

                    </form>

                </div>

            </div>

        </div>

        @endif

    </div>
</section>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let firstAddress = document.querySelector('input[name="selected_address"]:checked');

        if (firstAddress) {
            document.getElementById('selectedAddressId').value = firstAddress.value;
        }
    });

    function selectAddress(id) {
        document.getElementById('selectedAddressId').value = id;

        let radio = document.querySelector('input[name="selected_address"][value="' + id + '"]');

        if (radio) {
            radio.checked = true;
        }
    }

    function toggleNewAddress() {
        let form = document.getElementById('newAddressForm');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    function toggleEditAddress(id) {
        let form = document.getElementById('editAddress' + id);
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    document.getElementById('placeOrderForm').addEventListener('submit', function(e) {

        let paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;

        if (paymentMethod !== 'razorpay') {
            return true;
        }

        e.preventDefault();

        let addressId = document.getElementById('selectedAddressId').value;

        if (!addressId) {
            alert('Please select delivery address');
            return;
        }

        let formData = new FormData(this);

        fetch("{{ route('place.order') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json"
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {

                if (!data.razorpay_order_id) {
                    alert(data.message ?? 'Razorpay order not created');
                    console.log(data);
                    return;
                }

                let options = {
                    key: data.key,
                    amount: data.amount,
                    currency: "INR",
                    name: "My Store",
                    description: "Order Payment",
                    order_id: data.razorpay_order_id,

                    prefill: {
                        name: data.name,
                        email: data.email,
                        contact: data.phone
                    },

                    handler: function(response) {

                        fetch("{{ route('razorpay.payment') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "Accept": "application/json"
                                },
                                body: JSON.stringify({
                                    order_id: data.order_id,
                                    razorpay_order_id: response.razorpay_order_id,
                                    razorpay_payment_id: response.razorpay_payment_id,
                                    razorpay_signature: response.razorpay_signature
                                })
                            })
                            .then(res => res.json())
                            .then(result => {
                                if (result.success) {
                                    window.location.href = result.redirect_url;
                                } else {
                                    alert(result.message ?? 'Payment failed');
                                }
                            });
                    },

                    modal: {
                        ondismiss: function() {
                            alert('Payment cancelled');
                        }
                    }
                };

                let rzp = new Razorpay(options);
                rzp.open();
            })
            .catch(error => {
                console.log(error);
                alert('Something went wrong. Please try again.');
            });
    });
</script>

@endsection