@extends('layouts.app')

@section('title', 'Reset Password - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Reset Password" />
    <section class="space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="contact-form-wrap">
                        <h3 class="sec-title text-center mb-4">Set a New Password</h3>
                        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                        <form method="POST" action="{{ route('password.store') }}" class="row gy-3">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            <div class="col-12"><input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email', $email) }}" required></div>
                            <div class="col-12"><input type="password" name="password" class="form-control" placeholder="New Password" required></div>
                            <div class="col-12"><input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required></div>
                            <div class="col-12"><button class="th-btn btn-fw">Reset Password</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
