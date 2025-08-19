<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    public function getFormattedIdAttribute()
    {
        return 'PRM-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }

    public $timestamps = false;

    protected $fillable = ['name'];

    // Relationship with FacultyDistribution
    public function facultyDistributions()
    {
        return $this->hasMany(FacultyDistribution::class);
    }

    public function applicants()
    {
        return $this->hasMany(Applicant::class);
    }
}
