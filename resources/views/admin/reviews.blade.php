@extends('admin.layouts.app')
@section('title', 'Reviews')
@section('page_title', 'Reviews & Ratings')
@section('content')
<div class="xl-card">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Author</th><th>Rating</th><th>Review</th><th>Order</th><th>Approved</th><th></th></tr></thead>
            <tbody>
            @forelse ($reviews as $r)
                <tr>
                    <td>{{ $r->author_name ?? optional($r->user)->name }}</td>
                    <td>@for($i=0;$i<5;$i++)<i class="fa-{{ $i < $r->rating ? 'solid' : 'regular' }} fa-star text-warning"></i>@endfor</td>
                    <td>@if($r->title)<strong>{{ $r->title }}</strong><br>@endif<small>{{ Str::limit($r->body, 80) }}</small></td>
                    <td><small>{{ optional($r->order)->order_number }}</small></td>
                    <td>
                        <form method="POST" action="{{ route('admin.reviews.toggle', $r) }}" class="d-inline">@csrf<button class="btn btn-sm {{ $r->is_approved ? 'btn-success' : 'btn-outline-secondary' }}">{{ $r->is_approved ? 'Approved' : 'Pending' }}</button></form>
                    </td>
                    <td><form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button></form></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No reviews yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $reviews->links() }}
</div>
@endsection
