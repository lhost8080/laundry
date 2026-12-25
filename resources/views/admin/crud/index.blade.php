@extends('admin.layouts.app')

@section('title', $labels[1])
@section('page_title', $labels[1])

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <form method="GET" class="d-flex gap-2" style="max-width:320px">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search...">
            <button class="btn btn-sm btn-secondary">Search</button>
        </form>
        <a href="{{ route("admin.$key.create") }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add {{ $labels[0] }}</a>
    </div>

    <div class="xl-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        @foreach ($columns as $col)<th>{{ $col['label'] }}</th>@endforeach
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            @foreach ($columns as $col)
                                <td>
                                    @php $val = data_get($row, $col['key']); $type = $col['type'] ?? 'text'; @endphp
                                    @if ($type === 'image')
                                        <img src="{{ media($val) }}" style="width:48px;height:48px;object-fit:cover;border-radius:6px;">
                                    @elseif ($type === 'boolean')
                                        <form method="POST" action="{{ route("admin.$key.toggle", $row->id) }}" class="d-inline">
                                            @csrf <input type="hidden" name="column" value="{{ $col['key'] }}">
                                            <button class="btn btn-sm {{ $val ? 'btn-success' : 'btn-outline-secondary' }}">{{ $val ? 'Yes' : 'No' }}</button>
                                        </form>
                                    @elseif ($type === 'badge')
                                        <span class="badge bg-info">{{ $val }}</span>
                                    @else
                                        {{ Str::limit(is_scalar($val) ? $val : json_encode($val), 60) }}
                                    @endif
                                </td>
                            @endforeach
                            <td class="text-end">
                                <a href="{{ route("admin.$key.edit", $row->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                <form method="POST" action="{{ route("admin.$key.destroy", $row->id) }}" class="d-inline" onsubmit="return confirm('Delete this {{ strtolower($labels[0]) }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($columns) + 1 }}" class="text-center text-muted py-4">No {{ strtolower($labels[1]) }} yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $rows->links() }}
    </div>
@endsection
