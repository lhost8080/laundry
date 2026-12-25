@extends('admin.layouts.app')
@section('title', $user->exists ? 'Edit User' : 'Add User')
@section('page_title', $user->exists ? 'Edit User' : 'Add User')
@section('content')
<div class="xl-card">
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf @if($user->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Name*</label><input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Email*</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Role*</label><select name="role" class="form-select">@foreach ($roles as $r)<option value="{{ $r }}" @selected(old('role', $user->role)==$r)>{{ Str::headline($r) }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label">Password {{ $user->exists ? '(leave blank to keep)' : '*' }}</label><input type="password" name="password" class="form-control"></div>
            <div class="col-md-6 d-flex align-items-end"><div class="form-check form-switch"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" class="form-check-input" {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}><label class="form-check-label">Active</label></div></div>
        </div>
        <div class="mt-4"><button class="btn btn-primary">Save</button> <a href="{{ route('admin.users.index') }}" class="btn btn-light">Cancel</a></div>
    </form>
</div>
@endsection
