<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    public function getFormattedIdAttribute()
    {
        return 'APT-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }
    protected $fillable = [
        'user_id',
        'phone_no',
        'cnic',
        'gender',
        'DOB',
        'gar_name',
        'gar_cnic',
        'gar_phone_no',
        'postal_address',
        'permanent_address',
        'board_id',
        't_marks',
        'o_marks',
        'campus_id',
        'program_id',
        'slot_id',
        'status'
    ];

     // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function board()
    {
        return $this->belongsTo(Board::class);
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
