<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeenEpisode extends Model
{
    protected $table = 'deen_episodes';

    protected $fillable = ['lesson_title', 'speaker_name', 'topic_name', 'heard_on', 'paused_minute', 'finished', 'takeaway'];

    protected $casts = ['heard_on' => 'date', 'finished' => 'boolean'];
}
