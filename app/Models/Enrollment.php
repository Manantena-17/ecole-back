<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['student_id', 'course_id', 'status', 'payment_status'];

    public function student() { return $this->belongsTo(Student::class); }
    public function course()  { return $this->belongsTo(Course::class); }
}
