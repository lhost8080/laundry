@extends('admin.layouts.app')

@section('title', 'Modules')
@section('page_title', 'Modular Feature Control')

@section('content')
    <p class="text-muted">Enable or disable any feature/section without touching code. Core modules are always on.</p>

    @foreach ($groups as $group => $modules)
        <div class="xl-card mb-3">
            <h5 class="mb-3 text-capitalize">{{ $group }}</h5>
            <div class="row g-3">
                @foreach ($modules as $module)
                    <div class="col-md-4">
                        <div class="d-flex align-items-center justify-content-between border rounded p-3">
                            <div>
                                <div class="fw-semibold"><i class="fa-solid {{ $module->icon }} me-1 text-primary"></i> {{ $module->name }}</div>
                                @if ($module->is_core)<small class="text-muted">Core module</small>@endif
                            </div>
                            <form method="POST" action="{{ route('admin.modules.toggle', $module) }}">
                                @csrf
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" onchange="this.form.submit()"
                                        {{ $module->is_enabled ? 'checked' : '' }} {{ $module->is_core ? 'disabled' : '' }}>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
@endsection
