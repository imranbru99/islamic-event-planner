<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UmmahEvent extends Model
{
    protected $table = 'ummah_events';

    protected $fillable = ['event_name', 'kind', 'meets_on', 'masjid_name', 'expected', 'confirmed', 'plan'];

    protected $casts = ['meets_on' => 'datetime', 'confirmed' => 'boolean'];
}
