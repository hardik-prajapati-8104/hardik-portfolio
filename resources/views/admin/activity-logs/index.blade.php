@extends('layouts.admin')
@section('title', 'Activity Logs')
@section('actions')
    @can('activity-logs.delete')
    <form method="POST" action="{{ route('admin.activity-logs.purge') }}" class="d-flex gap-2" data-confirm="Purge old log entries?" data-confirm-text="Entries older than the chosen period are permanently deleted." data-confirm-btn="Yes, purge" data-no-lock>
        @csrf @method('DELETE')
        <select name="days" class="form-select form-select-sm w-auto" aria-label="Older than"><option value="30">Older than 30 days</option><option value="90" selected>Older than 90 days</option><option value="180">Older than 180 days</option><option value="365">Older than 1 year</option></select>
        <button class="btn btn-soft-danger btn-sm" type="submit"><i class="bi bi-trash3"></i> Purge</button>
    </form>
    @endcan
@endsection

@section('content')
<div class="card" data-aos="fade-up">
    <div class="card-body border-bottom filter-bar">
        <form method="GET" class="row g-2 align-items-end" data-no-lock>
            <div class="col-lg-3"><label class="form-label">Search</label><input type="search" name="q" class="form-control" value="{{ $filters['q'] ?? '' }}" placeholder="Description…"></div>
            <div class="col-lg-2 col-6"><label class="form-label">User</label><select name="user_id" class="form-select"><option value="">Everyone</option>@foreach($users as $u)<option value="{{ $u->id }}" @selected(($filters['user_id'] ?? '') == $u->id)>{{ $u->name }}</option>@endforeach</select></div>
            <div class="col-lg-2 col-6"><label class="form-label">Type</label><select name="action" class="form-select"><option value="">All</option>@foreach(array_keys(\App\Models\ActivityLog::ICONS) as $a)<option value="{{ $a }}" @selected(($filters['action'] ?? '') === $a)>{{ ucfirst($a) }}</option>@endforeach</select></div>
            <div class="col-lg-2 col-6"><label class="form-label">From</label><input type="date" name="from" class="form-control" value="{{ $filters['from'] ?? '' }}"></div>
            <div class="col-lg-2 col-6"><label class="form-label">To</label><input type="date" name="to" class="form-control" value="{{ $filters['to'] ?? '' }}"></div>
            <div class="col-lg-1 d-flex gap-1"><button class="btn btn-primary flex-grow-1" type="submit" aria-label="Filter"><i class="bi bi-funnel"></i></button><a href="{{ route('admin.activity-logs.index') }}" class="btn btn-light" aria-label="Reset"><i class="bi bi-x-lg"></i></a></div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Activity</th><th>User</th><th>IP address</th><th>When</th></tr></thead>
            <tbody>
            @forelse($logs as $l)
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><span class="row-ico sm"><i class="bi {{ $l->icon[0] }}"></i></span><span>{{ $l->description }}</span></div></td>
                    <td class="text-nowrap">{{ $l->user?->name ?? 'System' }}</td>
                    <td class="text-muted text-nowrap">{{ $l->ip_address ?: '—' }}</td>
                    <td class="text-nowrap">{{ $l->created_at->format('d M Y, h:i A') }}<small class="d-block text-muted">{{ $l->created_at->diffForHumans() }}</small></td>
                </tr>
            @empty
                <tr><td colspan="4"><x-empty-state icon="bi-clock-history" title="No activity found" /></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-transparent d-flex flex-wrap justify-content-between align-items-center gap-2"><small class="text-muted">{{ $logs->total() }} entries</small>{{ $logs->links() }}</div>
</div>
@endsection
