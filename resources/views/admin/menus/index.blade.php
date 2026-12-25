@extends('admin.layouts.app')
@section('title', 'Menus')
@section('page_title', 'Navigation Menus')
@section('content')
<div class="row g-3">
@foreach ($menus as $menu)
    <div class="col-md-6">
        <div class="xl-card">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0">{{ $menu->name }}</h5>
                <a href="{{ route('admin.menus.show', $menu) }}" class="btn btn-sm btn-primary">Manage</a>
            </div>
            <small class="text-muted">Location: {{ $menu->location }} · {{ $menu->items->count() }} top-level items</small>
        </div>
    </div>
@endforeach
</div>
@endsection
