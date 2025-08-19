<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Board extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    public function applicants()
    {
        return $this->hasMany(Applicant::class);
    }
}
