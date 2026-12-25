@extends('admin.layouts.app')

@section('title', ($item->exists ? 'Edit ' : 'Add ').$labels[0])
@section('page_title', ($item->exists ? 'Edit ' : 'Add ').$labels[0])

@section('content')
    <div class="xl-card">
        <form method="POST" action="{{ $item->exists ? route("admin.$key.update", $item->id) : route("admin.$key.store") }}" enctype="multipart/form-data">
            @csrf
            @if ($item->exists) @method('PUT') @endif
            <div class="row g-3">
                @foreach ($fields as $f)
                    @php
                        $name = $f['name'];
                        $type = $f['type'] ?? 'text';
                        $col = $f['col'] ?? 12;
                        $current = old($name, $item->{$name} ?? ($f['default'] ?? null));
                    @endphp
                    <div class="col-md-{{ $col }}">
                        <label class="form-label fw-semibold">{{ $f['label'] }}@if ($f['required'] ?? false)<span class="text-danger">*</span>@endif</label>

                        @if ($type === 'textarea')
                            <textarea name="{{ $name }}" rows="{{ $f['rows'] ?? 3 }}" class="form-control">{{ $current }}</textarea>
                        @elseif ($type === 'richtext')
                            <textarea name="{{ $name }}" rows="{{ $f['rows'] ?? 8 }}" class="form-control">{{ $current }}</textarea>
                            <small class="text-muted">HTML is allowed.</small>
                        @elseif ($type === 'list')
                            <textarea name="{{ $name }}" rows="{{ $f['rows'] ?? 5 }}" class="form-control" placeholder="One item per line">{{ is_array($current) ? implode("\n", $current) : $current }}</textarea>
                            <small class="text-muted">One item per line. Prefix with "-" to mark unavailable (pricing).</small>
                        @elseif ($type === 'keyvalue')
                            <textarea name="{{ $name }}" rows="4" class="form-control" placeholder="facebook: https://...">@if (is_array($current))@foreach ($current as $k => $v){{ $k }}: {{ $v }}
@endforeach @else{{ $current }}@endif</textarea>
                            <small class="text-muted">One "key: value" pair per line.</small>
                        @elseif ($type === 'boolean')
                            <div class="form-check form-switch">
                                <input type="hidden" name="{{ $name }}" value="0">
                                <input type="checkbox" name="{{ $name }}" value="1" class="form-check-input" {{ $current ? 'checked' : '' }}>
                            </div>
                        @elseif ($type === 'select')
                            <select name="{{ $name }}" class="form-select">
                                @foreach ($f['options'] as $optVal => $optLabel)
                                    <option value="{{ $optVal }}" @selected((string) $current === (string) $optVal)>{{ $optLabel }}</option>
                                @endforeach
                            </select>
                        @elseif ($type === 'image')
                            @if ($current)<div class="mb-2"><img src="{{ media($current) }}" style="height:70px;border-radius:8px;"></div>@endif
                            <input type="file" name="{{ $name }}" class="form-control" accept="image/*">
                            <small class="text-muted">Leave empty to keep the current image.</small>
                        @elseif ($type === 'number')
                            <input type="number" step="any" name="{{ $name }}" value="{{ $current }}" class="form-control">
                        @else
                            <input type="{{ $type }}" name="{{ $name }}" value="{{ $current }}" class="form-control">
                        @endif

                        @if (!empty($f['help']))<small class="text-muted d-block">{{ $f['help'] }}</small>@endif
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                <a href="{{ route("admin.$key.index") }}" class="btn btn-light">Cancel</a>
            </div>
        </form>
    </div>
@endsection
