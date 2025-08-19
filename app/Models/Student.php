<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    public function getFormattedIdAttribute()
    {
        return 'STD-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }

    protected $fillable = [
        'applicant_id',
        'campus_id',
        'program_id',
        'slot_id',
    ];

     // Relationships
    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function campus()
    {
        return $this->belongsTo(Campus::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

     public function slot()
    {
        return $this->belongsTo(Slot::class);
    }
}
