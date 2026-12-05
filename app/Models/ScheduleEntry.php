<?php

namespace App\Models;

use App\Support\Availability;
use Illuminate\Database\Eloquent\Model;

class ScheduleEntry extends Model
{
    protected $fillable = ['section', 'subject_code', 'room_id', 'day', 'start_min', 'end_min'];

    public function room() { return $this->belongsTo(Room::class); }

    public function cancellations() { return $this->hasMany(Cancellation::class); }

    public function getTimeAttribute(): string
    {
        return Availability::fmt($this->start_min) . ' – ' . Availability::fmt($this->end_min);
    }
}
