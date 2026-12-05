<?php

namespace App\Models;

use App\Support\Availability;
use Illuminate\Database\Eloquent\Model;

class RoomRequest extends Model
{
    protected $fillable = ['room_id', 'user_id', 'section', 'date', 'start_min', 'end_min', 'purpose', 'status', 'reviewed_by'];

    protected $casts = ['date' => 'date'];

    public function room() { return $this->belongsTo(Room::class); }

    public function user() { return $this->belongsTo(User::class); }

    public function getTimeAttribute(): string
    {
        return Availability::fmt($this->start_min) . ' – ' . Availability::fmt($this->end_min);
    }
}
