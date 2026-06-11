  @extends('layouts.frontend.app')
  @section('content')

  <!-- page-title -->
  <div class="tf-page-title">
      <div class="container-full">
          <div class="heading text-center">My Account</div>
      </div>
  </div>
  <!-- /page-title -->
  <!-- page-cart -->
  <section class="flat-spacing-11">
      <div class="container">
          <div class="row">
              <div class="col-lg-3">
                  <div class="wrap-sidebar-account">
                      <ul class="my-account-nav">
                          <li><span class="my-account-nav-item active">Dashboard</span></li>
                          <li><a href="{{ route('my.account.orders') }}" class="my-account-nav-item">Orders</a></li>
                           <!-- <li><a href="{{ route('my.account.address') }}" class="my-account-nav-item">Address</a></li>
                          <li><a href="{{ route('my.account.edit') }}" class="my-account-nav-item">Account Details</a></li> -->
                          <li><a href="{{ route('my.account.wishlist') }}" class="my-account-nav-item">Wishlist</a></li>
                          <li>
                              <form action="{{ route('admin.logout') }}" method="POST">
                                  @csrf
                                  <button type="submit" class="my-account-nav-item  w-100 text-start">
                                      Logout
                                  </button>
                              </form>
                          </li>
                      </ul>
                  </div>
              </div>
              <div class="col-lg-9">
                  <div class="my-account-content account-dashboard">
                      <div class="mb_60">
                          @auth
                          <h5 class="fw-5 mb_20">Hello {{ Auth::user()->name }}</h5>
                          <p class="mb-4">Here are your account details:</p>

                          <div class="row g-4 mb-5">
                              <div class="col-md-6">
                                  <div class="bg-light border rounded p-4">
                                      <h6 class="fw-bold mb-3">Account Information</h6>
                                      <p class="mb-2"><strong>Name:</strong> {{ Auth::user()->name }}</p>
                                      <p class="mb-2"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                                      <p class="mb-0"><strong>Member since:</strong> {{ Auth::user()->created_at->format('F j, Y') }}</p>
                                  </div>
                              </div>

                              <div class="col-md-6">
                                  <div class="bg-light border rounded p-4">
                                      <h6 class="fw-bold mb-3">Quick Links</h6>
                                      <ul class="list-unstyled mb-0">
                                          <li><a href="{{ route('my.account.orders') }}" class="text-dark">Recent orders</a></li>
                                          <li><a href="{{ route('my.account.address') }}" class="text-dark">Shipping & billing address</a></li>
                                          <li><a href="{{ route('my.account.edit') }}" class="text-dark">Edit account details</a></li>
                                      </ul>
                                  </div>
                              </div>
                          </div>

                          <p>
                              From your account dashboard you can view your <a class="text_primary"
                                  href="{{ route('my.account.orders') }}">recent orders</a>, manage your <a
                                  class="text_primary" href="{{ route('my.account.address') }}">shipping and billing
                                  address</a>, and <a class="text_primary" href="{{ route('my.account.edit') }}">edit your
                                  password and account details</a>.
                          </p>
                          @else
                          <h5 class="fw-5 mb_20">Hello Guest</h5>
                          <p>Please <a href="{{ route('login') }}">login</a> to view your account dashboard.</p>
                          @endauth
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </section>
  <!-- page-cart -->

  <div class="btn-sidebar-account">
      <button data-bs-toggle="offcanvas" data-bs-target="#mbAccount" aria-controls="offcanvas"><i
              class="icon icon-sidebar-2"></i></button>
  </div>
  @endsection