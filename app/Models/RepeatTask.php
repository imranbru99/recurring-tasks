<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepeatTask extends Model
{
    protected $table = 'repeat_tasks';

    protected $fillable = ['task', 'cadence', 'last_done', 'next_on', 'active'];

    protected $casts = ['last_done' => 'date', 'next_on' => 'date', 'active' => 'boolean'];
}
