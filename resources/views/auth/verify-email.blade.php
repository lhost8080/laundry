@extends('layouts.app')

@section('title', 'Verify Email - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Verify Email" />
    <section class="space">
        <div class="container text-center">
            <h3 class="sec-title">Verify Your Email Address</h3>
            <p>Thanks for signing up! Please check your email for a verification link. If you didn't receive it, request another below.</p>
            @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button class="th-btn">Resend Verification Email</button>
            </form>
        </div>
    </section>
@endsection
