@extends('layouts.admin')
@section('title', 'Profile')

@section('content')
<div class="card mb-4" data-aos="fade-up">
    <div class="card-body">
        <div class="row align-items-center g-4">
            <div class="col-lg-7 d-flex align-items-center gap-3 flex-wrap">
                <img src="{{ $user->avatar_url }}" class="avatar profile-avatar" alt="{{ $user->name }}">
                <div class="min-w-0">
                    <h3 class="mb-1">{{ $user->name }}</h3>
                    <div class="text-muted">{{ $user->designation ?: 'No designation set' }}@if($user->company_name) · {{ $user->company_name }}@endif</div>
                    <div class="text-muted small mt-1"><i class="bi bi-envelope me-1"></i>{{ $user->email }}</div>
                    <div class="mt-2">@foreach($user->roles as $r)<span class="badge badge-soft-danger me-1">{{ $r->name }}</span>@endforeach
                        <span class="text-muted small">Member since {{ $user->created_at->format('F Y') }}</span></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3 text-lg-end justify-content-lg-end">
                    <div class="col-4 col-lg-auto"><div class="profile-stat"><span class="stat-icon red"><i class="bi bi-envelope-check"></i></span><div><small class="text-muted">Handled</small><div class="fs-4 fw-medium lh-1">{{ $stats['handled'] }}</div></div></div></div>
                    <div class="col-4 col-lg-auto"><div class="profile-stat"><span class="stat-icon green"><i class="bi bi-check2-all"></i></span><div><small class="text-muted">Completed</small><div class="fs-4 fw-medium lh-1">{{ $stats['completed'] }}</div></div></div></div>
                    <div class="col-4 col-lg-auto"><div class="profile-stat"><span class="stat-icon dark"><i class="bi bi-activity"></i></span><div><small class="text-muted">Activities</small><div class="fs-4 fw-medium lh-1">{{ $stats['activities'] }}</div></div></div></div>
                </div>
            </div>
        </div>
    </div>
    <ul class="nav nav-tabs-line px-3" role="tablist">
        @foreach(['overview' => 'Overview', 'edit' => 'Edit Profile', 'settings' => 'Account Settings', 'password' => 'Change Password', 'timeline' => 'Activity Timeline'] as $key => $label)
            <li class="nav-item"><a class="nav-link {{ $tab === $key ? 'active' : '' }}" href="{{ route('admin.profile.show', ['tab' => $key]) }}">{{ $label }}</a></li>
        @endforeach
    </ul>
</div>

<div class="card" data-aos="fade-up" data-aos-delay="60">
    @if($tab === 'overview')
        <div class="card-header"><h5>Biodata</h5></div>
        <div class="card-body">
            <p class="mb-4" style="white-space:pre-wrap">{{ $user->bio ?: 'No bio added yet. Use “Edit Profile” to tell your team about yourself.' }}</p>
            <h6 class="mb-3 pb-2 border-bottom">Personal Info</h6>
            <dl class="kv row mb-0">
                <div class="col-md-6"><dt>Full name</dt><dd>{{ $user->name }}</dd></div>
                <div class="col-md-6"><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                <div class="col-md-6"><dt>Phone</dt><dd>{{ $user->phone ?: '—' }}</dd></div>
                <div class="col-md-6"><dt>Designation</dt><dd>{{ $user->designation ?: '—' }}</dd></div>
                <div class="col-md-6"><dt>Company</dt><dd>{{ $user->company_name ?: '—' }}</dd></div>
                <div class="col-md-6"><dt>Last sign-in</dt><dd>{{ $user->last_login_at?->format('d M Y, h:i A') ?? '—' }}@if($user->last_login_ip) <small class="text-muted">({{ $user->last_login_ip }})</small>@endif</dd></div>
                <div class="col-12"><dt>Address</dt><dd style="white-space:pre-wrap">{{ $user->address ?: '—' }}</dd></div>
            </dl>
        </div>

    @elseif($tab === 'edit')
        @can('profile.edit')
        <div class="card-header"><h5>Edit Profile</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="row g-3" novalidate>
                @csrf @method('PUT')
                <div class="col-12 d-flex align-items-center gap-4 flex-wrap mb-2">
                    <div class="avatar-upload">
                        <img src="{{ $user->avatar_url }}" id="avatarPreview" class="avatar" width="110" height="110" alt="">
                        <label class="edit-badge" for="avatar" title="Change photo"><i class="bi bi-camera"></i></label>
                    </div>
                    <div>
                        <input type="file" name="avatar" id="avatar" class="form-control @error('avatar') is-invalid @enderror" accept="image/png,image/jpeg,image/webp" data-preview="#avatarPreview">
                        @error('avatar')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        <div class="form-text">JPG, PNG or WebP · min 64×64 px · max 2 MB.</div>
                    </div>
                </div>
                <x-form.input name="name" label="Full name" :value="$user->name" :required="true" col="col-md-6" />
                <x-form.input name="email" label="Email" type="email" :value="$user->email" :required="true" col="col-md-6" />
                <x-form.input name="phone" label="Phone number" type="tel" :value="$user->phone" col="col-md-6" />
                <x-form.input name="designation" label="Designation" :value="$user->designation" col="col-md-6" />
                <x-form.input name="company_name" label="Company name" :value="$user->company_name" col="col-md-6" />
                <x-form.textarea name="address" label="Address" :value="$user->address" :rows="2" col="col-md-6" />
                <x-form.textarea name="bio" label="Bio" :value="$user->bio" :rows="4" maxlength="2000" data-counter="#bioCount" />
                <div class="col-12 text-end text-muted small" style="margin-top:-.5rem"><span id="bioCount"></span></div>
                <div class="col-12 d-flex gap-2">
                    <button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> Save changes</button>
                </div>
            </form>
            @if($user->avatar)
                <form method="POST" action="{{ route('admin.profile.avatar.destroy') }}" class="mt-3" data-confirm="Remove profile picture?" data-confirm-btn="Yes, remove" data-no-lock>
                    @csrf @method('DELETE')<button class="btn btn-sm btn-soft-danger" type="submit"><i class="bi bi-trash3 me-1"></i> Remove current picture</button>
                </form>
            @endif
        </div>
        @else
            <div class="card-body"><x-empty-state icon="bi-lock" title="You do not have permission to edit your profile" /></div>
        @endcan

    @elseif($tab === 'settings')
        @can('profile.edit')
        <div class="card-header"><h5>Account Settings</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.profile.settings') }}" class="row g-4" style="max-width:640px">
                @csrf @method('PUT')
                <x-form.select name="per_page" label="Rows per page in lists" :options="[10 => '10', 15 => '15', 25 => '25', 50 => '50', 100 => '100']" :value="$user->per_page" :required="true" help="Used for enquiries and notifications." />
                <x-form.switch name="notify_new_enquiries" label="Notify me about new enquiries" :checked="$user->setting('notify_new_enquiries', true)" help="Adds an in-app notification whenever a visitor submits the contact form." />
                <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i> Save settings</button></div>
            </form>
        </div>
        @else
            <div class="card-body"><x-empty-state icon="bi-lock" title="You do not have permission to change settings" /></div>
        @endcan

    @elseif($tab === 'password')
        @can('profile.edit')
        <div class="card-header"><h5>Change Password</h5></div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.profile.password') }}" class="row g-3" style="max-width:520px" novalidate>
                @csrf @method('PUT')
                <x-form.input name="current_password" label="Current password" type="password" :required="true" :toggle="true" autocomplete="current-password" />
                <x-form.input name="password" label="New password" type="password" :required="true" :toggle="true" autocomplete="new-password" help="Min 8 characters with upper &amp; lower case letters and a number." />
                <x-form.input name="password_confirmation" label="Confirm new password" type="password" :required="true" :toggle="true" autocomplete="new-password" />
                <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-key me-1"></i> Update password</button></div>
            </form>
        </div>
        @else
            <div class="card-body"><x-empty-state icon="bi-lock" title="You do not have permission to change your password" /></div>
        @endcan

    @else
        <div class="card-header"><h5>Activity Timeline</h5></div>
        <div class="card-body">
            @if($activities->isEmpty())
                <x-empty-state icon="bi-clock-history" title="No activity yet" />
            @else
                <div class="timeline">
                    @foreach($activities as $a)
                        <div class="timeline-item"><span class="timeline-dot {{ $a->icon[1] }}"></span>
                            <div class="d-flex justify-content-between gap-3 flex-wrap"><div>{{ $a->description }}</div>
                                <small class="text-muted">{{ $a->created_at->format('d M Y, h:i A') }}</small></div></div>
                    @endforeach
                </div>
                <div class="mt-4">{{ $activities->links() }}</div>
            @endif
        </div>
    @endif
</div>
@endsection
