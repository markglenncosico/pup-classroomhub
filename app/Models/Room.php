<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['name', 'restricted', 'restriction_note'];

    protected $casts = ['restricted' => 'boolean'];
}
