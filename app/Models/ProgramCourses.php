<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramCourses extends Model
{
    protected $timestamp = false;
    protected $fillable = [
        'program_id',
        'course_id',
        'compulsory',
    ];

    // Relationships
    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
