<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentMaster extends Model
{
    protected $table = 'enrollmentmaster';

    protected $fillable = [
        'enMasterid',
        'studentnumber',
        'semester',
        'acadyear',
        'program',
        'yearsec'
    ];

    

}
