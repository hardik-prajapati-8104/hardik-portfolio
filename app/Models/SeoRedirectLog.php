<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A served redirect (redirect_id set) or a 404 "broken link" (status_code 404). */
class SeoRedirectLog extends Model
{
    protected $table = 'seo_redirect_logs';

    public $timestamps = false;

    protected $fillable = ['redirect_id', 'requested_path', 'destination', 'status_code', 'referrer_host', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function redirect()
    {
        return $this->belongsTo(SeoRedirect::class, 'redirect_id');
    }
}
