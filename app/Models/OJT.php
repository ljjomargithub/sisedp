<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OJT extends Model
{
    protected $table = 'ojt';
    protected $primaryKey = 'ojtid';

    protected $fillable = [
       'title',
       'fullname',
       'currentaddress',
       'Gender',
       'CompanyName',
       'CompanyAddress',
       'cmpcoorfn',
       'cmpcoorjp',
       'endrecpfn',
       'endrecpjp',
       'guardian',
       'messgracc',
       'studentid',
       'semay',
       'program'
    ];
}
