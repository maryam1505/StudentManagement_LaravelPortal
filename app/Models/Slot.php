<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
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
