@extends('layouts.app')

@section('title', '404 - Page Not Found')

@section('content')
    <x-breadcrumb title="404 - Error Page" />

    <div class="space">
        <div class="container">
            <div class="error-page text-center">
                <div class="error-img"><img src="{{ theme_asset('img/theme-img/error.svg') }}" alt="404 image"></div>
                <div class="error-content">
                    <h2 class="error-title"><span class="text-theme">OooPs!</span> Page Not Found</h2>
                    <p class="error-text">Oops! The page you are looking for does not exist. It might have been moved or deleted. Please check and try again.</p>
                    <a href="{{ url('/') }}" class="th-btn th-radius"><i class="fal fa-home me-2"></i>Back To Home</a>
                </div>
            </div>
        </div>
    </div>
@endsection
