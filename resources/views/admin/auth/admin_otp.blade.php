<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('front_assets/img/DigiRush_Solution.png') }}" type="image/png" />
    
    <!-- CSS Files -->
    <link href="{{ asset('public/assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/assets/css/pace.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="{{ asset('public/assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/css/icons.css') }}" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <script src="{{ asset('public/assets/js/pace.min.js') }}"></script>

    <title>OTP Verification - DigiRush Solution</title>
</head>

<body>
    <div class="wrapper">
        <div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-5 col-xl-4">
                        <div class="card shadow rounded-4">
                            <div class="card-body p-4">
                                <div class="text-center mb-4">
                                    <h5 class="mt-3 mb-0">OTP Verification</h5>
                                    <p class="text-muted">Please enter the OTP sent to the entered mail</p>
                                </div>

                                <!-- OTP Form Start -->
                                <form action="{{ route('admin.verify.otp') }}" method="post">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="otpInput" class="form-label">Enter OTP</label>
                                        <input type="text" name="otp" class="form-control" id="otpInput"
                                            placeholder="Enter OTP" required>
                                        @error('otp')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="d-grid mb-3">
                                        <button type="submit" class="btn btn-primary btn-lg">Verify</button>
                                    </div>
                                    
                                </form>
                                <!-- OTP Form End -->

                                <hr class="my-4" />
                                

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="{{ asset('public/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('public/assets/js/app.js') }}"></script>
</body>

</html>
