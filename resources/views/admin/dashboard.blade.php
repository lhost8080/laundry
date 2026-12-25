@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-xl-3 col-md-6">
                <div class="stat-card d-flex align-items-center justify-content-between" style="background:{{ $stat['color'] }}">
                    <div>
                        <div style="font-size:28px;font-weight:700;">{{ $stat['value'] }}</div>
                        <div>{{ $stat['label'] }}</div>
                    </div>
                    <i class="fa-solid {{ $stat['icon'] }}" style="font-size:34px;opacity:.5;"></i>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="xl-card">
                <h5 class="mb-3">Recent Messages</h5>
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Name</th><th>Subject</th><th>Received</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($recentMessages as $m)
                                <tr class="{{ $m->is_read ? '' : 'fw-bold' }}">
                                    <td>{{ $m->name }}</td>
                                    <td>{{ Str::limit($m->subject ?: $m->message, 40) }}</td>
                                    <td>{{ $m->created_at->diffForHumans() }}</td>
                                    <td><a href="{{ route('admin.messages.show', $m) }}" class="btn btn-sm btn-outline-primary">View</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-3">No messages yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="xl-card">
                <h5 class="mb-3">Quick Actions</h5>
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.services.create') }}" class="btn btn-outline-primary"><i class="fa-solid fa-plus"></i> Add Service</a>
                    <a href="{{ route('admin.sliders.create') }}" class="btn btn-outline-primary"><i class="fa-solid fa-plus"></i> Add Hero Slide</a>
                    <a href="{{ route('admin.posts.create') }}" class="btn btn-outline-primary"><i class="fa-solid fa-plus"></i> Add Blog Post</a>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-gear"></i> Site Settings</a>
                    <a href="{{ route('admin.modules.index') }}" class="btn btn-outline-secondary"><i class="fa-solid fa-toggle-on"></i> Manage Modules</a>
                </div>
            </div>
        </div>
    </div>
@endsection
