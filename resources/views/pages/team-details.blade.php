@extends('layouts.app')

@section('title', $member->name.' - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb :title="$member->name" :items="['Team' => route('team.index')]" />

    <section class="space">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 mb-4 mb-xl-0">
                    <div class="team-details-img"><img class="w-100" src="{{ media($member->photo, 'img/team/team_details.jpg') }}" alt="{{ $member->name }}"></div>
                </div>
                <div class="col-xl-7">
                    <div class="ps-xl-4">
                        <h2 class="sec-title">{{ $member->name }}</h2>
                        <p class="team-desig text-theme mb-3">{{ $member->role }}</p>
                        <p>{{ $member->bio }}</p>
                        <div class="th-social style-mask mt-3">
                            @foreach (['facebook' => 'fa-facebook-f', 'twitter' => 'fa-twitter', 'instagram' => 'fa-instagram', 'linkedin' => 'fa-linkedin-in'] as $key => $icon)
                                @if ($url = data_get($member->socials, $key))
                                    <a target="_blank" href="{{ $url }}"><i class="fab {{ $icon }}"></i></a>
                                @endif
                            @endforeach
                        </div>
                        @if ($member->email || $member->phone)
                            <ul class="list-unstyled mt-4">
                                @if ($member->phone)<li><i class="fas fa-phone text-theme"></i> {{ $member->phone }}</li>@endif
                                @if ($member->email)<li><i class="fas fa-envelope text-theme"></i> {{ $member->email }}</li>@endif
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
