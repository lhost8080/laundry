@extends('layouts.app')

@section('title', 'Contact Us - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Contact" />

    <section class="space">
        <div class="container">
            <div class="row gy-4 mb-5">
                <div class="col-lg-4"><div class="contact-info"><div class="contact-info_icon"><i class="fas fa-location-dot"></i></div><div class="media-body"><h4 class="box-title">Our Address</h4><span class="contact-info_text">{{ setting('contact_address') }}</span></div></div></div>
                <div class="col-lg-4"><div class="contact-info"><div class="contact-info_icon"><i class="fas fa-phone"></i></div><div class="media-body"><h4 class="box-title">Phone Number</h4><a class="contact-info_link" href="tel:{{ preg_replace('/\s+/', '', setting('contact_phone')) }}">{{ setting('contact_phone') }}</a></div></div></div>
                <div class="col-lg-4"><div class="contact-info"><div class="contact-info_icon"><i class="fas fa-envelope"></i></div><div class="media-body"><h4 class="box-title">Email Address</h4><a class="contact-info_link" href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></div></div></div>
            </div>

            <div class="row">
                <div class="col-lg-7">
                    <div class="contact-form-wrap">
                        <h3 class="sec-title">Get In Touch</h3>
                        @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                        <form method="POST" action="{{ route('contact.store') }}" class="row gy-3">
                            @csrf
                            <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Your Name" value="{{ old('name') }}" required></div>
                            <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}" required></div>
                            <div class="col-md-6"><input type="text" name="phone" class="form-control" placeholder="Phone Number" value="{{ old('phone') }}"></div>
                            <div class="col-md-6"><input type="text" name="subject" class="form-control" placeholder="Subject" value="{{ old('subject') }}"></div>
                            <div class="col-12"><textarea name="message" class="form-control" rows="5" placeholder="Your Message" required>{{ old('message') }}</textarea></div>
                            <div class="col-12"><button class="th-btn">Send Message</button></div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="contact-map h-100">
                        <iframe src="{{ setting('google_map', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31708!2d3.47!3d6.44') }}" allowfullscreen="" loading="lazy" style="width:100%;height:100%;min-height:400px;border:0;"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
