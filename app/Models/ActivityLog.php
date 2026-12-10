<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $fillable = ['user_id', 'action', 'description', 'subject_type', 'subject_id', 'properties', 'ip_address'];

    protected function casts(): array
    {
        return ['properties' => 'array'];
    }

    /** icon + colour per action family, used by the timeline UIs. */
    public const ICONS = [
        'login' => ['bi-box-arrow-in-right', 'success'],
        'logout' => ['bi-box-arrow-right', 'secondary'],
        'created' => ['bi-plus-circle', 'success'],
        'updated' => ['bi-pencil-square', 'primary'],
        'deleted' => ['bi-trash', 'danger'],
        'status' => ['bi-arrow-repeat', 'warning'],
        'password' => ['bi-key', 'dark'],
        'note' => ['bi-chat-left-text', 'info'],
        'export' => ['bi-download', 'info'],
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public function getIconAttribute(): array
    {
        $family = explode('.', $this->action)[0];

        return self::ICONS[$family] ?? ['bi-activity', 'secondary'];
    }

    /**
     * Record an activity. $action format: "family" or "family.detail" (e.g. "updated.contact").
     */
    public static function record(string $action, string $description, ?Model $subject = null, array $properties = [], ?int $userId = null): self
    {
        return static::create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'description' => mb_substr($description, 0, 500),
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'properties' => $properties ?: null,
            'ip_address' => request()->ip(),
        ]);
    }
}
