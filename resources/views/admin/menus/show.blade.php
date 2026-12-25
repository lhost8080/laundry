@extends('admin.layouts.app')
@section('title', $menu->name)
@section('page_title', 'Menu: '.$menu->name)
@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="xl-card">
            <h5 class="mb-3">Items</h5>
            <table class="table align-middle">
                <thead><tr><th>Label</th><th>URL</th><th>Parent</th><th>Order</th><th></th></tr></thead>
                <tbody>
                @foreach ($allItems as $item)
                    <tr>
                        <td>{{ $item->label }}</td>
                        <td><small>{{ Str::limit($item->url, 30) }}</small></td>
                        <td>{{ optional($allItems->firstWhere('id', $item->parent_id))->label ?? '—' }}</td>
                        <td>{{ $item->order }}</td>
                        <td><form method="POST" action="{{ route('admin.menus.items.destroy', $item) }}" onsubmit="return confirm('Remove?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button></form></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="xl-card">
            <h5 class="mb-3">Add Item</h5>
            <form method="POST" action="{{ route('admin.menus.items.store', $menu) }}">
                @csrf
                <div class="mb-2"><label class="form-label">Label*</label><input type="text" name="label" class="form-control" required></div>
                <div class="mb-2"><label class="form-label">URL*</label><input type="text" name="url" class="form-control" value="/" required></div>
                <div class="mb-2"><label class="form-label">Parent</label><select name="parent_id" class="form-select"><option value="">— Top level —</option>@foreach ($allItems->whereNull('parent_id') as $p)<option value="{{ $p->id }}">{{ $p->label }}</option>@endforeach</select></div>
                <div class="mb-2"><label class="form-label">Order</label><input type="number" name="order" class="form-control" value="0"></div>
                <button class="btn btn-primary">Add Item</button>
            </form>
        </div>
    </div>
</div>
@endsection
