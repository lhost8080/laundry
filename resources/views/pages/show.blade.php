@extends('layouts.app')

@section('title', ($page->meta_title ?: $page->title).' - '.setting('site_name', 'X-Laundry'))
@section('meta_description', $page->meta_description)

@section('content')
    <x-breadcrumb :title="$page->title" />

    <section class="space">
        <div class="container">
            <div class="page-content">{!! $page->content !!}</div>
        </div>
    </section>
@endsection
