@extends('admin.layouts.app')
@section('title', 'Message')
@section('page_title', 'Message Details')
@section('content')
<div class="xl-card">
    <h5>{{ $message->subject ?: 'No subject' }}</h5>
    <p class="text-muted mb-1">From <strong>{{ $message->name }}</strong> &lt;{{ $message->email }}&gt; @if($message->phone) · {{ $message->phone }} @endif</p>
    <p class="text-muted">{{ $message->created_at->format('d M Y, g:i A') }}</p>
    <hr>
    <p style="white-space:pre-line">{{ $message->message }}</p>
    <a href="mailto:{{ $message->email }}" class="th-btn btn btn-primary mt-3">Reply by Email</a>
    <a href="{{ route('admin.messages.index') }}" class="btn btn-light mt-3">Back</a>
</div>
@endsection
