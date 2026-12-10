@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
{{-- Statistic cards (all values come from the database) --}}
<div class="row g-3 g-xl-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3"><x-stat-card icon="bi-eye" color="red" :value="$stats['visitors']['value']" label="Total Website Visitors" :change="$stats['visitors']['change']" :delay="0" /></div>
    <div class="col-12 col-sm-6 col-xl-3"><x-stat-card icon="bi-envelope-paper" color="dark" :value="$stats['total']['value']" label="Total Contact Enquiries" :change="$stats['total']['change']" :delay="80" /></div>
    <div class="col-12 col-sm-6 col-xl-3"><x-stat-card icon="bi-hourglass-split" color="amber" :value="$stats['pending']['value']" label="Pending Enquiries" :change="$stats['pending']['change']" :delay="160" /></div>
    <div class="col-12 col-sm-6 col-xl-3"><x-stat-card icon="bi-check2-circle" color="green" :value="$stats['completed']['value']" label="Completed Enquiries" :change="$stats['completed']['change']" :delay="240" /></div>
</div>

<div class="row g-3 g-xl-4 mb-4">
    {{-- Enquiries overview --}}
    <div class="col-xl-5" data-aos="fade-up">
        <div class="card h-100">
            <div class="card-header"><h5>Contact Enquiries Overview</h5></div>
            <div class="card-body">
                <div class="seg-bar mb-3">
                    @foreach($overview['rows'] as $r)
                        <span class="st-{{ $r['key'] }}" style="width:0" data-w="{{ $r['percent'] }}" title="{{ $r['label'] }}"></span>
                    @endforeach
                </div>
                <div class="d-flex justify-content-between mb-4 pb-3 border-bottom">
                    <span class="text-muted">Total enquiries received</span>
                    <strong>{{ number_format($overview['total']) }}</strong>
                </div>
                <div class="row g-3">
                    @foreach($overview['rows'] as $r)
                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot st-{{ $r['key'] }}"></span>
                                <span>{{ $r['label'] }}</span>
                            </div>
                            <div class="ps-3 ms-1"><strong>{{ number_format($r['count']) }}</strong> <small class="text-muted">({{ $r['percent'] }}%)</small></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Monthly chart --}}
    <div class="col-xl-7" data-aos="fade-up" data-aos-delay="80">
        <div class="card h-100">
            <div class="card-header">
                <h5>Monthly Enquiries</h5>
                <div class="btn-group btn-group-sm" role="group" aria-label="Year">
                    @foreach($years as $y)
                        <button type="button" class="btn btn-light {{ $y === $year ? 'active' : '' }}" data-year="{{ $y }}">{{ $y }}</button>
                    @endforeach
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3"><span class="text-muted">Enquiries in selected year</span>
                    <div class="stat-value" id="chartTotal">{{ number_format($monthly['sum']) }}</div></div>
                <div class="chart-box" data-aos="zoom-in" data-aos-delay="150">
                    <canvas id="monthlyChart" data-url="{{ route('admin.dashboard.chart') }}" data-chart='@json($monthly)'></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-xl-4 mb-4">
    {{-- Recent submissions --}}
    <div class="col-xl-8" data-aos="fade-up">
        <div class="card h-100">
            <div class="card-header">
                <h5>Recent Contact Submissions</h5>
                @can('contacts.view')<a href="{{ route('admin.contacts.index') }}" class="small fw-medium">View all</a>@endcan
            </div>
            @can('contacts.view')
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead><tr><th>Name</th><th>Subject</th><th>Status</th><th>Received</th><th></th></tr></thead>
                        <tbody>
                        @forelse($recentContacts as $c)
                            <tr>
                                <td><div class="fw-medium">{{ $c->name }}</div><small class="text-muted">{{ $c->email }}</small></td>
                                <td class="cell-truncate">{{ $c->subject }}</td>
                                <td><x-status-badge :status="$c->status" /></td>
                                <td class="text-nowrap text-muted">{{ $c->created_at->diffForHumans() }}</td>
                                <td class="text-end"><a href="{{ route('admin.contacts.show', $c) }}" class="btn btn-sm btn-light btn-icon" aria-label="View"><i class="bi bi-eye"></i></a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><x-empty-state icon="bi-envelope" title="No enquiries yet" /></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="card-body"><x-empty-state icon="bi-lock" title="You do not have access to enquiries" /></div>
            @endcan
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="col-xl-4" data-aos="fade-up" data-aos-delay="80">
        <div class="card h-100">
            <div class="card-header"><h5>Quick Actions</h5></div>
            <div class="card-body d-grid gap-2">
                @can('contacts.create')<a href="{{ route('admin.contacts.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>Add enquiry</a>@endcan
                @can('contacts.export')<a href="{{ route('admin.contacts.export') }}" data-no-ajax class="btn btn-light"><i class="bi bi-download me-2"></i>Export enquiries (CSV)</a>@endcan
                @can('contact-details.view')<a href="{{ route('admin.contact-details.edit') }}" class="btn btn-light"><i class="bi bi-geo-alt me-2"></i>Edit contact details</a>@endcan
                @can('users.create')<a href="{{ route('admin.users.create') }}" class="btn btn-light"><i class="bi bi-person-plus me-2"></i>Add administrator</a>@endcan
                @can('menus.view')<a href="{{ route('admin.menus.index') }}" class="btn btn-light"><i class="bi bi-list-nested me-2"></i>Manage menus</a>@endcan
                @can('profile.view')<a href="{{ route('admin.profile.show') }}" class="btn btn-light"><i class="bi bi-person-circle me-2"></i>My profile</a>@endcan
            </div>
        </div>
    </div>
</div>

<div class="row g-3 g-xl-4">
    {{-- Recent activities --}}
    <div class="col-lg-6" data-aos="fade-up">
        <div class="card h-100">
            <div class="card-header">
                <h5>Recent Activities</h5>
                @can('activity-logs.view')<a href="{{ route('admin.activity-logs.index') }}" class="small fw-medium">View all</a>@endcan
            </div>
            <div class="card-body">
                @if($activities->isEmpty())
                    <x-empty-state icon="bi-clock-history" title="No activity recorded yet" />
                @else
                    <div class="timeline">
                        @foreach($activities as $a)
                            <div class="timeline-item">
                                <span class="timeline-dot {{ $a->icon[1] }}"></span>
                                <div class="d-flex justify-content-between gap-2">
                                    <div class="min-w-0"><div>{{ $a->description }}</div><small class="text-muted">{{ $a->user?->name ?? 'System' }}</small></div>
                                    <small class="text-muted text-nowrap">{{ $a->created_at->diffForHumans(null, true, true) }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Latest notifications --}}
    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
        <div class="card h-100">
            <div class="card-header">
                <h5>Latest Notifications</h5>
                @can('notifications.view')<a href="{{ route('admin.notifications.index') }}" class="small fw-medium">View all</a>@endcan
            </div>
            <div class="card-body py-2">
                @forelse($notifications as $n)
                    <a href="{{ route('admin.notifications.open', $n->id) }}" class="row-item text-body">
                        <span class="row-ico"><i class="bi {{ $n->data['icon'] ?? 'bi-bell' }}"></i></span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-medium text-truncate">{{ $n->data['title'] ?? 'Notification' }}</div>
                            <small class="text-muted text-truncate d-block">{{ $n->data['message'] ?? '' }}</small>
                        </div>
                        <div class="text-end"><small class="text-muted d-block">{{ $n->created_at->diffForHumans(null, true, true) }}</small>
                            @if(!$n->read_at)<span class="badge badge-soft-danger">New</span>@endif</div>
                    </a>
                @empty
                    <x-empty-state icon="bi-bell-slash" title="No notifications" />
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
