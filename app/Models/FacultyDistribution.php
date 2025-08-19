<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacultyDistribution extends Model
{
    protected $fillable = [
        'faculty_id',
        'campus_id',
        'program_id',
        'course_id',
        'slot_id',
    ];
    // Relationships
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function slot()
    {
        return $this->belongsTo(Slot::class);
    }
}
