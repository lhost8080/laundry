@extends('admin.layouts.app')
@section('title', 'Users')
@section('page_title', 'Users & Staff')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search...">
        <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All roles</option>
            @foreach ($roles as $r)<option value="{{ $r }}" @selected(request('role')==$r)>{{ Str::headline($r) }}</option>@endforeach
        </select>
    </form>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add User</a>
</div>
<div class="xl-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Active</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($users as $u)
                <tr>
                    <td>{{ $u->name }}</td><td>{{ $u->email }}</td>
                    <td><span class="badge bg-secondary">{{ Str::headline($u->role) }}</span></td>
                    <td>{!! $u->is_active ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-danger">No</span>' !!}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Delete user?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No users.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>
@endsection
