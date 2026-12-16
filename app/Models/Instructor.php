<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['name', 'email', 'specialty'];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
