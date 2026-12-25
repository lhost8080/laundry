@extends('layouts.app')

@section('title', 'Login - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Login" />
    <section class="space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="contact-form-wrap">
                        <h3 class="sec-title text-center mb-4">Welcome Back</h3>
                        @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                        <form method="POST" action="{{ route('login') }}" class="row gy-3">
                            @csrf
                            <div class="col-12"><input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required autofocus></div>
                            <div class="col-12"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
                            <div class="col-6"><label><input type="checkbox" name="remember"> Remember me</label></div>
                            <div class="col-6 text-end"><a href="{{ route('password.request') }}">Forgot password?</a></div>
                            <div class="col-12"><button class="th-btn btn-fw">Login</button></div>
                            <div class="col-12 text-center">Don't have an account? <a href="{{ route('register') }}">Register</a></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
