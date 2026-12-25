@extends('layouts.app')

@section('title', 'Register - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Register" />
    <section class="space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="contact-form-wrap">
                        <h3 class="sec-title text-center mb-4">Create Your Account</h3>
                        @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
                        <form method="POST" action="{{ route('register') }}" class="row gy-3">
                            @csrf
                            <div class="col-12"><input type="text" name="name" class="form-control" placeholder="Full Name" value="{{ old('name') }}" required></div>
                            <div class="col-12"><input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required></div>
                            <div class="col-12"><input type="text" name="phone" class="form-control" placeholder="Phone Number" value="{{ old('phone') }}"></div>
                            <div class="col-md-6"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
                            <div class="col-md-6"><input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required></div>
                            <div class="col-12"><input type="text" name="referral_code" class="form-control" placeholder="Referral Code (optional)" value="{{ old('referral_code', request('ref')) }}"></div>
                            <div class="col-12"><button class="th-btn btn-fw">Register</button></div>
                            <div class="col-12 text-center">Already have an account? <a href="{{ route('login') }}">Login</a></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
