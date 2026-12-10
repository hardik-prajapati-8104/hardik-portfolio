@extends('layouts.admin')
@section('title', 'Profile')

@section('content')
    {{-- Loaded here (inside #main) so it also applies when the admin swaps pages without a full reload. --}}
    <link rel="stylesheet"
        href="{{ url('public/assets/backend/css/profile.css') }}?v={{ @filemtime(public_path('assets/backend/css/profile.css')) ?: 1 }}">

    @php
        $tabs = [
            'overview' => ['Profile', 'bi-person', 'How you appear to the rest of the team.'],
            'edit' => ['Edit Profile', 'bi-pencil-square', 'Update your photo and personal details.'],
            'settings' => ['Account Settings', 'bi-sliders', 'Lists, notifications and preferences.'],
            'password' => ['Change Password', 'bi-shield-lock', 'Keep your account secure.'],
            'timeline' => ['Activity Timeline', 'bi-clock-history', 'Everything you have done recently.'],
        ];
        [$tabTitle, $tabIcon, $tabSub] = $tabs[$tab];
    @endphp

    <div class="pf">
        {{-- ───────── Sidebar ───────── --}}
        <aside class="pf-side" data-aos="fade-up">
            <nav class="pf-nav" aria-label="Profile sections">
                @foreach($tabs as $key => [$label, $icon])
                    <a href="{{ route('admin.profile.show', ['tab' => $key]) }}"
                        class="pf-nav-link {{ $tab === $key ? 'active' : '' }}" @if($tab === $key) aria-current="page" @endif>
                        <i class="bi {{ $icon }}"></i><span>{{ $label }}</span>
                    </a>
                @endforeach
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="pf-signout" data-no-lock>
                @csrf
                <button type="submit" class="pf-nav-link"><i class="bi bi-box-arrow-right"></i><span>Sign
                        out</span></button>
            </form>
        </aside>

        {{-- ───────── Panel ───────── --}}
        <section class="pf-panel" data-aos="fade-up" data-aos-delay="60">
            <header class="pf-head">
                <span class="pf-head-icon"><i class="bi {{ $tabIcon }}"></i></span>
                <div>
                    <h2>{{ $tabTitle }}</h2>
                    <p>{{ $tabSub }}</p>
                </div>
            </header>

            @if($tab === 'overview')
                <div class="pf-identity">
                    <img src="{{ $user->avatar_url }}" class="pf-avatar" alt="{{ $user->name }}">
                    <div class="min-w-0">
                        <h3>{{ $user->name }}</h3>
                        <div class="pf-muted">{{ $user->designation ?: 'No designation set' }}@if($user->company_name) ·
                        {{ $user->company_name }}@endif</div>
                        <div class="pf-muted"><i class="bi bi-envelope me-1"></i>{{ $user->email }}</div>
                        <div class="pf-badges">
                            @foreach($user->roles as $r)<span class="pf-badge">{{ $r->name }}</span>@endforeach
                            <span class="pf-muted">Member since {{ $user->created_at->format('F Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="pf-stats">
                    <div class="pf-stat"><span class="pf-stat-icon red"><i class="bi bi-envelope-check"></i></span>
                        <div><small>Handled</small><strong>{{ $stats['handled'] }}</strong></div>
                    </div>
                    <div class="pf-stat"><span class="pf-stat-icon green"><i class="bi bi-check2-all"></i></span>
                        <div><small>Completed</small><strong>{{ $stats['completed'] }}</strong></div>
                    </div>
                    <div class="pf-stat"><span class="pf-stat-icon dark"><i class="bi bi-activity"></i></span>
                        <div><small>Activities</small><strong>{{ $stats['activities'] }}</strong></div>
                    </div>
                </div>

                <h4 class="pf-section">About</h4>
                <p class="pf-bio">{{ $user->bio ?: 'No bio added yet. Use “Edit Profile” to tell your team about yourself.' }}
                </p>

                <h4 class="pf-section">Personal info</h4>
                <dl class="pf-grid">
                    <div>
                        <dt>Full name</dt>
                        <dd>{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd>{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt>Phone</dt>
                        <dd>{{ $user->phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt>Designation</dt>
                        <dd>{{ $user->designation ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt>Company</dt>
                        <dd>{{ $user->company_name ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt>Last sign-in</dt>
                        <dd>{{ $user->last_login_at?->format('d M Y, h:i A') ?? '—' }}@if($user->last_login_ip)
                        <small>({{ $user->last_login_ip }})</small>@endif</dd>
                    </div>
                    <div class="wide">
                        <dt>Address</dt>
                        <dd style="white-space:pre-wrap">{{ $user->address ?: '—' }}</dd>
                    </div>
                </dl>

            @elseif($tab === 'edit')
                @can('profile.edit')
                    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data"
                        class="pf-form row g-3" novalidate>
                        @csrf @method('PUT')
                        <div class="col-12 pf-photo">
                            <div class="avatar-upload">
                                <img src="{{ $user->avatar_url }}" id="avatarPreview" class="avatar" width="110" height="110"
                                    alt="">
                                <label class="edit-badge" for="avatar" title="Change photo"><i class="bi bi-camera"></i></label>
                            </div>
                            <div class="flex-grow-1">
                                <input type="file" name="avatar" id="avatar"
                                    class="form-control @error('avatar') is-invalid @enderror"
                                    accept="image/png,image/jpeg,image/webp" data-preview="#avatarPreview">
                                @error('avatar')
                                <div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                <div class="form-text">JPG, PNG or WebP · min 64×64 px · max 2 MB.</div>
                            </div>
                        </div>
                        <x-form.input name="name" label="Full name" :value="$user->name" :required="true" col="col-md-6" />
                        <x-form.input name="email" label="Email" type="email" :value="$user->email" :required="true"
                            col="col-md-6" />
                        <x-form.input name="phone" label="Phone number" type="tel" :value="$user->phone" col="col-md-6" />
                        <x-form.input name="designation" label="Designation" :value="$user->designation" col="col-md-6" />
                        <x-form.input name="company_name" label="Company name" :value="$user->company_name" col="col-md-6" />
                        <x-form.textarea name="address" label="Address" :value="$user->address" :rows="2" col="col-md-6" />
                        <x-form.textarea name="bio" label="Bio" :value="$user->bio" :rows="4" maxlength="2000"
                            data-counter="#bioCount" help="A sentence or two for your profile." />
                        <div class="col-12 text-end pf-muted" style="margin-top:-.5rem"><span id="bioCount"></span></div>
                        <div class="col-12 d-flex gap-2 flex-wrap align-items-center">
                            <button class="pf-btn" type="submit"><i class="bi bi-check2"></i> Save changes</button>
                        </div>
                    </form>
                    @if($user->avatar)
                        <form method="POST" action="{{ route('admin.profile.avatar.destroy') }}" class="mt-3"
                            data-confirm="Remove profile picture?" data-confirm-btn="Yes, remove" data-no-lock>
                            @csrf @method('DELETE')<button class="pf-btn ghost danger" type="submit"><i class="bi bi-trash3"></i> Remove
                                current picture</button>
                        </form>
                    @endif
                @else
                    <x-empty-state icon="bi-lock" title="You do not have permission to edit your profile" />
                @endcan

            @elseif($tab === 'settings')
                @can('profile.edit')
                    <form method="POST" action="{{ route('admin.profile.settings') }}" class="pf-form pf-narrow row g-4">
                        @csrf @method('PUT')
                        <x-form.select name="per_page" label="Rows per page in lists" :options="[10 => '10', 15 => '15', 25 => '25', 50 => '50', 100 => '100']" :value="$user->per_page" :required="true"
                            help="Used for enquiries and notifications." />
                        <x-form.switch name="notify_new_enquiries" label="Notify me about new enquiries"
                            :checked="$user->setting('notify_new_enquiries', true)"
                            help="Adds an in-app notification whenever a visitor submits the contact form." />
                        <div class="col-12"><button class="pf-btn" type="submit"><i class="bi bi-check2"></i> Save settings</button>
                        </div>
                    </form>
                @else
                    <x-empty-state icon="bi-lock" title="You do not have permission to change settings" />
                @endcan

            @elseif($tab === 'password')
                @can('profile.edit')
                    <form method="POST" action="{{ route('admin.profile.password') }}" class="pf-form pf-narrow row g-3" novalidate>
                        @csrf @method('PUT')
                        <x-form.input name="current_password" label="Current password" placeholder="Enter your current password" type="password" :required="true"
                            :toggle="true" autocomplete="current-password" />
                        <x-form.input name="password" label="New password" placeholder="Enter your new password" type="password" :required="true" :toggle="true"
                            autocomplete="new-password" help="Min 8 characters with upper &amp; lower case letters and a number." />
                        <x-form.input name="password_confirmation" label="Confirm new password" placeholder="Confirm your new password" type="password" :required="true"
                            :toggle="true" autocomplete="new-password" />
                        <div class="col-12"><button class="pf-btn" type="submit"><i class="bi bi-key"></i> Update password</button>
                        </div>
                    </form>
                @else
                    <x-empty-state icon="bi-lock" title="You do not have permission to change your password" />
                @endcan

            @else
                @if($activities->isEmpty())
                    <x-empty-state icon="bi-clock-history" title="No activity yet" />
                @else
                    <div class="timeline">
                        @foreach($activities as $a)
                            <div class="timeline-item"><span class="timeline-dot {{ $a->icon[1] }}"></span>
                                <div class="d-flex justify-content-between gap-3 flex-wrap">
                                    <div>{{ $a->description }}</div>
                                    <small class="pf-muted">{{ $a->created_at->format('d M Y, h:i A') }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4">{{ $activities->links() }}</div>
                @endif
            @endif
        </section>
    </div>
@endsection