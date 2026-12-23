<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $guarded = [];


    public function department()
    {
        return $this->belongsTo(Department::class);
    }



    protected $casts = [
        'date_of_birth' => 'date',
    ];
    protected function getAgeAttribute()
    {
        return $this->date_of_birth->age;
    }
}
