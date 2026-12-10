@extends('layouts.admin')
@section('title', 'Contact Enquiries')
@section('actions')
    <div class="d-flex gap-2">
        @can('contacts.export')<a class="btn btn-light btn-sm" data-no-ajax href="{{ route('admin.contacts.export', $filters) }}"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV</a>@endcan
        @can('contacts.create')<a class="btn btn-primary btn-sm" href="{{ route('admin.contacts.create') }}"><i class="bi bi-plus-lg me-1"></i> Add enquiry</a>@endcan
    </div>
@endsection

@section('content')
<div class="d-flex flex-wrap gap-2 mb-3" data-aos="fade-up">
    <a href="{{ route('admin.contacts.index', array_merge($filters, ['status' => null])) }}" class="chip {{ empty($filters['status']) ? 'active' : '' }}">All <span class="n">{{ $counts->sum() }}</span></a>
    @foreach(\App\Models\Contact::STATUSES as $key => $label)
        <a href="{{ route('admin.contacts.index', array_merge($filters, ['status' => $key])) }}" class="chip {{ ($filters['status'] ?? null) === $key ? 'active' : '' }}">
            <span class="legend-dot st-{{ $key }}"></span>{{ $label }} <span class="n">{{ $counts[$key] ?? 0 }}</span>
        </a>
    @endforeach
</div>

<div class="card" data-aos="fade-up">
    <div class="card-body border-bottom filter-bar">
        <form method="GET" action="{{ route('admin.contacts.index') }}" class="row g-2 align-items-end" data-no-lock>
            <div class="col-lg-4 col-md-12"><label class="form-label">Search</label>
                <input type="search" name="q" class="form-control" value="{{ $filters['q'] ?? '' }}" placeholder="Name, email, phone, subject, message…"></div>
            <div class="col-lg-2 col-md-4"><label class="form-label">Status</label>
                <select name="status" class="form-select"><option value="">All</option>
                    @foreach(\App\Models\Contact::STATUSES as $k => $l)<option value="{{ $k }}" @selected(($filters['status'] ?? null) === $k)>{{ $l }}</option>@endforeach
                </select></div>
            <div class="col-lg-2 col-md-4 col-6"><label class="form-label">From</label><input type="date" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}"></div>
            <div class="col-lg-2 col-md-4 col-6"><label class="form-label">To</label><input type="date" name="to" class="form-control" value="{{ $filters['to'] ?? '' }}"></div>
            <div class="col-lg-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-light" aria-label="Reset"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>

    <form method="POST" action="{{ route('admin.contacts.bulk') }}" id="bulkForm" data-no-lock>
        @csrf
        <input type="hidden" name="action" id="bulkAction"><input type="hidden" name="status" id="bulkStatus">
        <div class="px-3 py-2 border-bottom d-none align-items-center gap-2 flex-wrap" id="bulkBar">
            <strong><span id="bulkCount">0</span> selected</strong>
            @can('contacts.edit')
            <select class="form-select form-select-sm w-auto" id="bulkStatusSelect">
                <option value="">Set status…</option>
                @foreach(\App\Models\Contact::STATUSES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach
            </select>
            @endcan
            @can('contacts.delete')<button type="button" class="btn btn-sm btn-soft-danger" id="bulkDelete"><i class="bi bi-trash3 me-1"></i>Delete selected</button>@endcan
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" @if($contacts->count()) data-datatable="server" @endif>
                <thead><tr>
                    <th class="no-sort" style="width:36px"><input class="form-check-input" type="checkbox" data-check-all="rows" aria-label="Select all"></th>
                    <th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Message</th><th>Submitted</th><th>Status</th><th class="text-end">Actions</th>
                </tr></thead>
                <tbody>
                @forelse($contacts as $c)
                    <tr>
                        <td><input class="form-check-input" type="checkbox" name="ids[]" value="{{ $c->id }}" data-check-item="rows" aria-label="Select"></td>
                        <td class="fw-medium">{{ $c->name }}</td>
                        <td><a href="mailto:{{ $c->email }}">{{ $c->email }}</a></td>
                        <td class="text-nowrap">{{ $c->phone ?: '—' }}</td>
                        <td class="cell-truncate" title="{{ $c->subject }}">{{ $c->subject }}</td>
                        <td class="cell-truncate text-muted" title="{{ $c->message }}">{{ \Illuminate\Support\Str::limit($c->message, 60) }}</td>
                        <td class="text-nowrap">{{ $c->created_at->format('d M Y') }}<small class="d-block text-muted">{{ $c->created_at->format('h:i A') }}</small></td>
                        <td><x-status-badge :status="$c->status" /></td>
                        <td class="table-actions">
                            <a href="{{ route('admin.contacts.show', $c) }}" class="btn btn-sm btn-light btn-icon" data-bs-toggle="tooltip" data-bs-title="View details" aria-label="View"><i class="bi bi-eye"></i></a>
                            @can('contacts.delete')<button type="submit" form="del-{{ $c->id }}" class="btn btn-sm btn-soft-danger btn-icon" data-bs-toggle="tooltip" data-bs-title="Delete" aria-label="Delete"><i class="bi bi-trash3"></i></button>@endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9"><x-empty-state icon="bi-envelope-open" title="No enquiries found" text="Try changing or clearing your filters." /></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </form>

    {{-- Delete buttons must be outside the bulk form (nested forms are invalid HTML) --}}
    @can('contacts.delete')
        <div class="d-none">
            @foreach($contacts as $c)
                <form id="del-{{ $c->id }}" method="POST" action="{{ route('admin.contacts.destroy', $c) }}" data-confirm="Delete this enquiry?" data-confirm-text="{{ $c->name }} — this cannot be undone." data-confirm-btn="Yes, delete" data-no-lock>@csrf @method('DELETE')</form>
            @endforeach
        </div>
    @endcan

    <div class="card-footer bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small class="text-muted">Showing {{ $contacts->firstItem() ?? 0 }}–{{ $contacts->lastItem() ?? 0 }} of {{ $contacts->total() }}</small>
        {{ $contacts->links() }}
    </div>
</div>
@endsection

