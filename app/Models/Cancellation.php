<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancellation extends Model
{
    protected $fillable = ['schedule_entry_id', 'date', 'reason', 'user_id'];
}
