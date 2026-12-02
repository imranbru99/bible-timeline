<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimelineEvent extends Model
{
    protected $table = 'timeline_events';

    protected $fillable = ['event_name', 'era_name', 'book_name', 'teach_order', 'canon_note', 'core', 'summary'];

    protected $casts = ['core' => 'boolean'];
}
