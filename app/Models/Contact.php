<?php

namespace App\Models;

use App\Services\DashboardService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Contact extends Model
{
    use HasFactory;

    public const STATUSES = [
        'new' => 'New',
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'completed' => 'Completed',
        'rejected' => 'Rejected',
    ];

    public const STATUS_COLORS = [
        'new' => 'info',
        'pending' => 'warning',
        'in_progress' => 'primary',
        'completed' => 'success',
        'rejected' => 'danger',
    ];

    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message', 'status', 'admin_notes',
        'ip_address', 'user_agent', 'handled_by', 'handled_at',
    ];

    protected function casts(): array
    {
        return ['handled_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        $bust = fn () => DashboardService::bust();
        static::saved($bust);
        static::deleted($bust);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function activities(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }

    /** Apply the listing filters shared by the index page and the CSV export. */
    public function scopeFilter(Builder $q, array $f): Builder
    {
        return $q
            ->when($f['q'] ?? null, function (Builder $q, string $term) {
                $like = '%'.addcslashes($term, '%_\\').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('subject', 'like', $like)
                    ->orWhere('message', 'like', $like));
            })
            ->when($f['status'] ?? null, fn (Builder $q, string $s) => $q->where('status', $s))
            ->when($f['from'] ?? null, fn (Builder $q, string $d) => $q->whereDate('created_at', '>=', $d))
            ->when($f['to'] ?? null, fn (Builder $q, string $d) => $q->whereDate('created_at', '<=', $d));
    }
}
