@extends('layouts.admin')
@section('title', 'Notifications')
@section('actions')
    <div class="d-flex gap-2">
        @if($unread)<form method="POST" action="{{ route('admin.notifications.read-all') }}" data-no-lock>@csrf<button class="btn btn-light btn-sm" type="submit"><i class="bi bi-check2-all me-1"></i> Mark all read</button></form>@endif
        @if($total > $unread)<form method="POST" action="{{ route('admin.notifications.clear-read') }}" data-confirm="Clear all read notifications?" data-confirm-btn="Yes, clear" data-no-lock>@csrf @method('DELETE')<button class="btn btn-soft-danger btn-sm" type="submit"><i class="bi bi-trash3 me-1"></i> Clear read</button></form>@endif
    </div>
@endsection

@section('content')
<div class="d-flex gap-2 mb-3">
    <a class="chip {{ $filter === 'all' ? 'active' : '' }}" href="{{ route('admin.notifications.index') }}">All <span class="n">{{ $total }}</span></a>
    <a class="chip {{ $filter === 'unread' ? 'active' : '' }}" href="{{ route('admin.notifications.index', ['filter' => 'unread']) }}">Unread <span class="n">{{ $unread }}</span></a>
</div>
<div class="card" data-aos="fade-up">
    <div class="card-body py-2">
        @forelse($notifications as $n)
            <div class="row-item">
                <span class="row-ico"><i class="bi {{ $n->data['icon'] ?? 'bi-bell' }}"></i></span>
                <a href="{{ route('admin.notifications.open', $n->id) }}" class="flex-grow-1 min-w-0 text-body">
                    <div class="fw-medium text-truncate">{{ $n->data['title'] ?? 'Notification' }} @if(!$n->read_at)<span class="badge badge-soft-danger ms-1">New</span>@endif</div>
                    <small class="text-muted d-block text-truncate">{{ $n->data['message'] ?? '' }}</small>
                </a>
                <small class="text-muted text-nowrap hide-sm">{{ $n->created_at->diffForHumans() }}</small>
                <x-delete-form :action="route('admin.notifications.destroy', $n->id)" title="Remove this notification?" text="" />
            </div>
        @empty
            <x-empty-state icon="bi-bell-slash" title="No notifications" text="New enquiries will appear here." />
        @endforelse
    </div>
    @if($notifications->hasPages())<div class="card-footer bg-transparent">{{ $notifications->links() }}</div>@endif
</div>
@endsection
