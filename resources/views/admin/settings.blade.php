@extends('admin.layouts.app')

@section('title', 'Settings')
@section('page_title', 'Site Settings')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <ul class="nav nav-pills mb-3">
            @foreach ($groups as $group => $items)
                <li class="nav-item"><a class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="pill" href="#tab-{{ $group }}">{{ ucfirst($group) }}</a></li>
            @endforeach
        </ul>

        <div class="tab-content xl-card">
            @foreach ($groups as $group => $items)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab-{{ $group }}">
                    <div class="row g-3">
                        @foreach ($items as $setting)
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ Str::headline($setting->key) }}</label>
                                @if ($setting->type === 'textarea')
                                    <textarea name="settings[{{ $setting->key }}]" rows="3" class="form-control">{{ $setting->value }}</textarea>
                                @elseif ($setting->type === 'boolean')
                                    <div class="form-check form-switch">
                                        <input type="hidden" name="settings[{{ $setting->key }}]" value="0">
                                        <input type="checkbox" name="settings[{{ $setting->key }}]" value="1" class="form-check-input" {{ $setting->value ? 'checked' : '' }}>
                                    </div>
                                @elseif ($setting->type === 'image')
                                    @if ($setting->value)<div class="mb-2"><img src="{{ media($setting->value) }}" style="height:50px;"></div>@endif
                                    <input type="hidden" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}">
                                    <input type="file" name="files[{{ $setting->key }}]" class="form-control" accept="image/*">
                                @else
                                    <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="form-control">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-3"><button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Settings</button></div>
    </form>
@endsection
