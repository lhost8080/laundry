@extends('layouts.app')

@section('title', 'Our Team - '.setting('site_name', 'X-Laundry'))

@section('content')
    <x-breadcrumb title="Team" />

    <section class="team-area space">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                @forelse ($team as $member)
                    <div class="col-xl-3 col-md-6">
                        <div class="th-team team-box">
                            <div class="team-img">
                                <img src="{{ media($member->photo, 'img/team/team_1_1.jpg') }}" alt="{{ $member->name }}">
                                <div class="th-social">
                                    @foreach (['facebook' => 'fa-facebook-f', 'twitter' => 'fa-twitter', 'instagram' => 'fa-instagram'] as $key => $icon)
                                        <a target="_blank" href="{{ data_get($member->socials, $key, '#') }}"><i class="fab {{ $icon }}"></i></a>
                                    @endforeach
                                </div>
                            </div>
                            <div class="team-content">
                                <div class="media-body">
                                    <h3 class="box-title"><a href="{{ route('team.show', $member) }}">{{ $member->name }}</a></h3>
                                    <span class="team-desig">{{ $member->role }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">No team members yet.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
