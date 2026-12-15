<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One real-user Core Web Vitals measurement (see public/assets/js/sxo-vitals.js and VitalsController). */
class WebVital extends Model
{
    public $timestamps = false;

    protected $fillable = ['page_path', 'metric', 'device', 'value', 'created_at'];

    protected function casts(): array
    {
        return ['value' => 'float', 'created_at' => 'datetime'];
    }
}
