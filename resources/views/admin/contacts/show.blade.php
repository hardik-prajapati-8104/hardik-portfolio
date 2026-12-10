@extends('layouts.admin')
@section('title', 'Enquiry #'.$contact->id)
@section('crumbs')<li class="breadcrumb-item"><a href="{{ route('admin.contacts.index') }}">Enquiries</a></li>@endsection
@section('actions')
    <div class="d-flex gap-2">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Back</a>
        <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: '.$contact->subject) }}" class="btn btn-primary btn-sm"><i class="bi bi-reply me-1"></i> Reply by email</a>
        @can('contacts.delete')<x-delete-form :action="route('admin.contacts.destroy', $contact)" title="Delete this enquiry?" text="It will be permanently removed." label="Delete" class="btn btn-sm btn-soft-danger" />@endcan
    </div>
@endsection

@section('content')
<div class="row g-3 g-xl-4">
    <div class="col-xl-8">
        <div class="card mb-4" data-aos="fade-up">
            <div class="card-header"><h5>{{ $contact->subject }}</h5><x-status-badge :status="$contact->status" /></div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="row-ico" style="width:52px;height:52px;font-size:1.3rem"><i class="bi bi-person"></i></span>
                    <div><div class="fw-medium fs-6">{{ $contact->name }}</div>
                        <small class="text-muted">Received {{ $contact->created_at->format('d M Y, h:i A') }} · {{ $contact->created_at->diffForHumans() }}</small></div>
                </div>
                <p class="text-muted small text-uppercase fw-semibold mb-2">Message</p>
                <div class="p-3 rounded-3" style="background:var(--bg);white-space:pre-wrap;word-break:break-word">{{ $contact->message }}</div>
            </div>
        </div>

        @can('contacts.edit')
        <div class="card" data-aos="fade-up">
            <div class="card-header"><h5><i class="bi bi-chat-left-text me-2 text-red"></i>Internal admin notes</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.contacts.notes', $contact) }}">
                    @csrf @method('PATCH')
                    <textarea name="admin_notes" rows="4" maxlength="5000" class="form-control @error('admin_notes') is-invalid @enderror" placeholder="Notes are only visible to administrators…">{{ old('admin_notes', $contact->admin_notes) }}</textarea>
                    @error('admin_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <button class="btn btn-primary btn-sm mt-3" type="submit"><i class="bi bi-save me-1"></i> Save notes</button>
                </form>
            </div>
        </div>
        @elseif($contact->admin_notes)
        <div class="card"><div class="card-header"><h5>Internal admin notes</h5></div><div class="card-body" style="white-space:pre-wrap">{{ $contact->admin_notes }}</div></div>
        @endcan
    </div>

    <div class="col-xl-4">
        <div class="card mb-4" data-aos="fade-up" data-aos-delay="60">
            <div class="card-header"><h5>Contact information</h5></div>
            <div class="card-body">
                <dl class="kv mb-0">
                    <dt>Email</dt><dd><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></dd>
                    <dt>Phone</dt><dd>@if($contact->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->phone) }}">{{ $contact->phone }}</a>@else — @endif</dd>
                    <dt>Handled by</dt><dd>{{ $contact->handler?->name ?? 'Not yet handled' }}@if($contact->handled_at)<small class="d-block text-muted">{{ $contact->handled_at->format('d M Y, h:i A') }}</small>@endif</dd>
                    <dt>IP address</dt><dd class="mb-0">{{ $contact->ip_address ?: '—' }}</dd>
                </dl>
            </div>
        </div>

        @can('contacts.edit')
        <div class="card mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card-header"><h5>Update status</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.contacts.status', $contact) }}" class="d-grid gap-2">
                    @csrf @method('PATCH')
                    @foreach(\App\Models\Contact::STATUSES as $k => $l)
                        <label class="d-flex align-items-center gap-2 p-2 rounded-3 border cursor-pointer" style="border-color:var(--border)">
                            <input class="form-check-input mt-0" type="radio" name="status" value="{{ $k }}" @checked($contact->status === $k)>
                            <span class="legend-dot st-{{ $k }}"></span>{{ $l }}
                        </label>
                    @endforeach
                    <button class="btn btn-primary mt-2" type="submit"><i class="bi bi-arrow-repeat me-1"></i> Update status</button>
                </form>
            </div>
        </div>
        @endcan

        <div class="card" data-aos="fade-up" data-aos-delay="140">
            <div class="card-header"><h5>History</h5></div>
            <div class="card-body">
                @forelse($activities as $a)
                    @if($loop->first)<div class="timeline">@endif
                    <div class="timeline-item"><span class="timeline-dot {{ $a->icon[1] }}"></span>
                        <div>{{ $a->description }}</div><small class="text-muted">{{ $a->user?->name ?? 'System' }} · {{ $a->created_at->diffForHumans() }}</small></div>
                    @if($loop->last)</div>@endif
                @empty
                    <p class="text-muted mb-0">No changes recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
