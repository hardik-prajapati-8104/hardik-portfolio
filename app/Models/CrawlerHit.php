<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One visit by a self-declared search / AI crawler (see App\Http\Middleware\LogCrawlerHits). */
class CrawlerHit extends Model
{
    public $timestamps = false;

    protected $fillable = ['bot', 'path', 'status', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}
