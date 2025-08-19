<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
    ];
    public function getFormattedIdAttribute()
    {
        return 'FAC-' . str_pad($this->id, 3, '0', STR_PAD_LEFT);
    }

    public function facultyDistributions()
    {
        return $this->hasMany(FacultyDistribution::class);
    }
}
