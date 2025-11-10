@extends('layouts.app')
@section('content')
  <section class="about_banner py_8"
    style=" background-image: url({{asset('public/assets/images/banner_bg_about.jpg')}});">
    <div class="container">
    <div class="row align-items-center">
      <div class="col-md-12">
      <div class="blog_banner">
        <h1>Register</h1>
      </div>
      </div>

    </div>
    </div>
  </section>
  <section class="user_login py_8">
    <div class="container">
    <h2>Create New Account</h2>
    <p>Already have an account? <a href="{{ route('user.login') }}">Log in instead!</a></p>
    <form action="{{ route('user.save') }}" method="post">
      @csrf
      <div class="form-group">
      <input type="text" name="name" placeholder="Name" required>
      </div>
      <div class="form-group">
      <input type="email" name="email" class="filled" placeholder="email" required>
      </div>
      <div class="form-group">
      <input type="password" name="password" class="filled" placeholder="Password" required>
      </div>
      <div class="form-group">
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      </div>
      <button type="submit" class="btn-register">REGISTER</button>
    </form>
    </div>
  </section>

@endsection