<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    public function getFormattedIdAttribute()
    {
        return 'CAP-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }
    public $timestamps = false;

    protected $fillable = ['name'];

    public function facultyDistributions()
    {
        return $this->hasMany(FacultyDistribution::class);
    }

    public function applicants()
    {
        return $this->hasMany(Applicant::class);
    }
}
