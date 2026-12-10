<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    public const SUPER_ADMIN_ROLE = 'Super Admin';

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'designation', 'company_name',
        'address', 'bio', 'avatar', 'settings', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'settings' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function handledContacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'handled_by');
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(self::SUPER_ADMIN_ROLE);
    }

    /** Read a value from the per-user settings JSON. */
    public function setting(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings, $key, $default);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::disk('public')->url($this->avatar);
        }

        // Neutral generated avatar (inline SVG with initials) - no external service needed.
        $initials = collect(preg_split('/\s+/', trim($this->name)))
            ->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="128" height="128"><rect width="128" height="128" fill="#DC2626"/>'
            .'<text x="50%" y="54%" dominant-baseline="middle" text-anchor="middle" font-family="Arial,sans-serif" font-size="52" font-weight="600" fill="#fff">'
            .e($initials).'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    public function getPerPageAttribute(): int
    {
        $n = (int) $this->setting('per_page', 15);

        return in_array($n, [10, 15, 25, 50, 100], true) ? $n : 15;
    }

    /**
     * Admins who should be told about something that needs $permission:
     * holders of the permission (directly or via a role) plus every Super Admin,
     * limited to active users who did not opt out of new-enquiry notices.
     */
    public static function notifiableFor(string $permission): Collection
    {
        $holders = static::permission($permission)->get();
        $supers = static::role(self::SUPER_ADMIN_ROLE)->get();

        return $holders->merge($supers)->unique('id')
            ->filter(fn (self $u) => $u->is_active && $u->setting('notify_new_enquiries', true))
            ->values();
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }
}
