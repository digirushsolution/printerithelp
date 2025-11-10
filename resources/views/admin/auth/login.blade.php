<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('front_assets/img/DigiRush_Solution.png') }}" type="image/png" />
    <link href="{{ asset('public/assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('public/assets/css/pace.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('public/assets/js/pace.min.js') }}"></script>
    <link href="{{ asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="{{ asset('public/assets/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/css/icons.css') }}" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <title>DigiRush Solution - Admin Dashboard</title>
</head>

<body class="">
    <div class="wrapper">
        <div class="section-authentication-signin d-flex align-items-center justify-content-center my-5 my-lg-0">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-5 col-xl-4">
                        <div class="card shadow rounded-4">
                            <div class="card-body p-4">
                                <div class="text-center mb-4">
                                    <h5 class="mt-3 mb-0">Printer It Help</h5>
                                    <p class="text-muted">Please log in to your account</p>
                                </div>

                                <form action="{{ route('login') }}" method="post">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="inputEmailAddress" class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" id="inputEmailAddress"
                                            placeholder="john@example.com" required>
                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="inputChoosePassword" class="form-label">Password</label>
                                        <div class="input-group" id="show_hide_password">
                                            <input type="password" name="password" class="form-control border-end-0"
                                                id="inputChoosePassword" placeholder="Enter Password" required>
                                        </div>
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="d-grid mb-3">
                                        <button type="submit" class="btn btn-primary btn-lg" id="loginBtn">Sign
                                            In</button>


                                    </div>
                                    <div class="mb-2">
                                        <a href="{{ route('register') }}">Don't have an account ? Create One!</a>
                                    </div>
                                    <div class="mb-2">
                                        <a href="{{ route('admin.forgot') }}">Forgot Password ?</a>
                                    </div>
                                </form>

                                <hr class="my-4" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery (before script) -->
    <script src="{{ asset('public/assets/js/jquery.min.js') }}"></script>

    <!-- Bootstrap -->
    <script src="{{ asset('public/assets/js/bootstrap.bundle.min.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#loginBtn').click(function() {
                $(this).prop('disabled', true);
                $(this).html('Sending OTP...');
                $(this).closest('form').submit();
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            $('#toggle-password').on('click', function() {
                let $input = $('#inputChoosePassword');
                let $icon = $(this).find('i');

                if ($input.attr('type') === 'password') {
                    $input.attr('type', 'text');
                    $icon.removeClass('bx-hide').addClass('bx-show');
                } else {
                    $input.attr('type', 'password');
                    $icon.removeClass('bx-show').addClass('bx-hide');
                }
            });
        });
    </script>

    <!-- App JS -->
    <script src="{{ asset('public/assets/js/app.js') }}"></script>


</body>

</html>
