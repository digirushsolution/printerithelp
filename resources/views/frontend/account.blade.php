@extends('layouts.app')
@section('content')
    <section class="about_banner py_8"
        style=" background-image: url({{ asset('public/assets/images/banner_bg_about.jpg') }});">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="blog_banner">
                        <h1>Account</h1>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="account py_8">
        <div class="container">
            <div class="row">
                <!-- Sidebar Navigation -->
                <div class="col-md-3 sidebar">
                    <ul class="nav nav-pills flex-md-column flex-row justify-content-around" id="dashboardTabs"
                        role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="dashboard-tab" data-bs-toggle="pill"
                                data-bs-target="#dashboard" type="button" role="tab"><i class="fa fa-tachometer"></i>
                                Dashboard</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="orders-tab" data-bs-toggle="pill" data-bs-target="#orders"
                                type="button" role="tab"><i class="fa fa-shopping-cart"></i> Orders</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="account-tab" data-bs-toggle="pill" data-bs-target="#account"
                                type="button" role="tab"><i class="fa fa-user"></i> Account Details</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <form action="{{ route('user.logout') }}" method="POST">
                                @csrf
                                <button class="nav-link" id="logout-tab" type="submit" role="tab"><i
                                        class="fa fa-sign-out"></i>
                                    Logout</button>
                            </form>

                        </li>
                    </ul>
                </div>

                <!-- Content Area -->
                <div class="col-md-9 tab-content" id="dashboardTabsContent">
                    <!-- Dashboard -->
                    <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
                        <h4>Dashboard</h4>
                        <p>Hello,
                            <strong>
                                @if (Auth::user()->name)
                                    {{ Auth::user()->name }}
                                @else
                                    User
                                @endif
                            </strong>
                        </p>
                        <p>From your account dashboard you can check your recent orders, manage your address and edit your
                            account
                            info.</p>
                    </div>

                    <!-- Orders -->
                        <div class="tab-pane fade" id="orders" role="tabpanel">
                            <h4>Orders</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered mt-3">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Address</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Invoice</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($orders as $index => $order)
                                            <tr>
                                                <td>{{$index+1}}</td>
                                                <td>{{$order->address}}</td>
                                                <td>{{$order->created_at->format('d M, y')}}</td>
                                                <td>{{$order->package->price}}</td>

                                               <td>
    <a href="{{ route('order.invoice.download', $order->id) }}" target="_blank">Download</a>
</td>

                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>

                    <!-- Account Details -->
                    <div class="tab-pane fade" id="account" role="tabpanel">
                        <h4>Account Details</h4>
                        <form action="{{ route('account.update') }}" method="POST" class="mt-4">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-6 mb-2">
                                    <input type="text" class="form-control" name="name"
                                        value="{{ Auth::user()->name ?? '' }}" placeholder="msmta devi">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6 mb-2">
                                    <input type="email" name="email" class="form-control"
                                        value="{{ Auth::user()->email }}" placeholder="mamta.digirush09@gmail.com">
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6 mb-2">
                                    <input type="text" class="form-control" name="phone"
                                        value="{{ Auth::user()->phone }}" placeholder="Phone" placeholder="912345678">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </form>
                    </div>

                    <!-- Logout -->
                    <div class="tab-pane fade" id="logout" role="tabpanel">
                        <h4>You have been logged out.</h4>
                    </div>
                </div>
            </div>
        </div>

    </section>
@endsection
