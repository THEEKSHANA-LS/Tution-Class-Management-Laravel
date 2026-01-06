<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'grade',
        'class_id',
        'enrollment_date'
    ];

    protected $casts = [
        'enrollment_date' => 'date'
    ];

    //connection with TutionClass model
    public function classModel()
    {
        return $this->belongsTo(TutionClass::class, 'class_id');
    }
}