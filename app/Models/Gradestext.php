<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gradestext extends Model
{
    protected $table = 'gradestext';

    protected $fillable = [
        'coursecode', 
        'teacher',
        'adviser',
        'program',
        'yrsec',
        'status',
        'gradetext',
        'semay',
        'chair'
    ];
}