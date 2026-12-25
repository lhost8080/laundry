@extends('layouts.app')

@section('title', 'Forgot Password - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Forgot Password" />
    <section class="space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="contact-form-wrap">
                        <h3 class="sec-title text-center mb-4">Reset Your Password</h3>
                        <p class="text-center">Enter your email and we'll send you a password reset link.</p>
                        @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                        <form method="POST" action="{{ route('password.email') }}" class="row gy-3">
                            @csrf
                            <div class="col-12"><input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required></div>
                            <div class="col-12"><button class="th-btn btn-fw">Send Reset Link</button></div>
                            <div class="col-12 text-center"><a href="{{ route('login') }}">Back to Login</a></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
