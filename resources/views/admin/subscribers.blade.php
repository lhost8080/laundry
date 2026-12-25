@extends('admin.layouts.app')
@section('title', 'Subscribers')
@section('page_title', 'Newsletter Subscribers')
@section('content')
<div class="xl-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Email</th><th>Subscribed</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($subscribers as $s)
                <tr><td>{{ $s->email }}</td><td>{{ $s->created_at->diffForHumans() }}</td>
                    <td class="text-end"><form method="POST" action="{{ route('admin.subscribers.destroy', $s) }}" onsubmit="return confirm('Remove?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button></form></td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">No subscribers.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $subscribers->links() }}
</div>
@endsection
