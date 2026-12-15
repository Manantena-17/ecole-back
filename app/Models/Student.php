<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['name', 'email', 'phone', 'enrolled_at'];
    protected $casts = ['enrolled_at' => 'datetime'];

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
