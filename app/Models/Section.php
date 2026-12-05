<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = ['name'];

    /** The one account that belongs to this section. */
    public function user()
    {
        return $this->hasOne(User::class, 'section', 'name');
    }
}
