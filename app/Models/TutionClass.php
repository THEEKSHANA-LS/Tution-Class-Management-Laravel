<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TutionClass extends Model
{
    protected $table = 'classes';
    
    protected $fillable = [
        'name',
        'subject',
        'teacher_name',
        'day_of_week',
        'start_time',
        'end_time',
        'description'
    ];

    //connection with Student model
    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }
}