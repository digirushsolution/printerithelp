@extends('layouts.app')
@section('content')
  <section class="about_banner py_8"
    style=" background-image: url({{asset('public/assets/images/banner_bg_about.jpg')}});">
    <div class="container">
    <div class="row align-items-center">
      <div class="col-md-12">
      <div class="blog_banner">
        <h1>Login</h1>
      </div>
      </div>

    </div>
    </div>
  </section>
  <section class="user_login py_8">
    <div class="container">
    <h2>Login to Your Account</h2>
    <form action="{{ route('user.login.post') }}" method="POST">
      @csrf
      <div class="form-group mt-2">
      <input type="email" name="email" placeholder="Email" value="" required>
      </div>
      <div class="form-group">
      <input type="password" name="password" placeholder="Password" required>
      </div>
      <button type="submit" class="btn-login">LOGIN</button>
    </form>
    <div class="register-link">
      No account? <a href="{{ route('user.register') }}">Create one here.</a>
    </div>
    </div>
  </section>

@endsection