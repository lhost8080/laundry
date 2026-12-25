@extends('admin.layouts.app')
@section('title', 'Messages')
@section('page_title', 'Contact Messages')
@section('content')
<div class="xl-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Received</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($messages as $m)
                <tr class="{{ $m->is_read ? '' : 'table-warning' }}">
                    <td>{{ $m->name }}</td><td>{{ $m->email }}</td>
                    <td>{{ Str::limit($m->subject ?: $m->message, 40) }}</td>
                    <td>{{ $m->created_at->diffForHumans() }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.messages.show', $m) }}" class="btn btn-sm btn-outline-primary">View</a>
                        <form method="POST" action="{{ route('admin.messages.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No messages.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $messages->links() }}
</div>
@endsection
