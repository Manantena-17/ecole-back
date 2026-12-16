<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['title', 'description', 'price', 'duration_hours', 'instructor_id'];
    protected $casts = ['price' => 'float'];

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
