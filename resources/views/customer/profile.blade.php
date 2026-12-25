@extends('layouts.app')

@section('title', 'My Profile - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="My Profile" />
    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">@include('customer._sidebar')</div>
                <div class="col-lg-8">
                    @if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
                    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

                    <div class="contact-form-wrap mb-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <img src="{{ media($user->avatar, 'img/team/team_1_1.jpg') }}" alt="avatar" style="width:72px;height:72px;border-radius:50%;object-fit:cover">
                            <div><h4 class="mb-0">{{ $user->name }}</h4><span class="text-muted">{{ $user->email }}</span></div>
                        </div>
                        <h5 class="mb-3">Edit Profile</h5>
                        <form method="POST" action="{{ route('customer.profile.update') }}" enctype="multipart/form-data" class="row gy-3">
                            @csrf @method('PUT')
                            <div class="col-md-6"><label>Full Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div>
                            <div class="col-md-6"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div>
                            <div class="col-md-6"><label>City</label><input type="text" name="city" class="form-control" value="{{ old('city', $user->city) }}"></div>
                            <div class="col-md-6"><label>State</label><input type="text" name="state" class="form-control" value="{{ old('state', $user->state) }}"></div>
                            <div class="col-12"><label>Address</label><input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}"></div>
                            <div class="col-12"><label>Profile Photo</label><input type="file" name="avatar" class="form-control" accept="image/*"></div>
                            <div class="col-12"><button class="th-btn">Save Changes</button></div>
                        </form>
                    </div>

                    <div class="contact-form-wrap">
                        <h5 class="mb-3">Change Password</h5>
                        <form method="POST" action="{{ route('customer.password.update') }}" class="row gy-3">
                            @csrf @method('PUT')
                            <div class="col-md-4"><label>Current Password</label><input type="password" name="current_password" class="form-control" required></div>
                            <div class="col-md-4"><label>New Password</label><input type="password" name="password" class="form-control" required></div>
                            <div class="col-md-4"><label>Confirm</label><input type="password" name="password_confirmation" class="form-control" required></div>
                            <div class="col-12"><button class="th-btn style3">Update Password</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
