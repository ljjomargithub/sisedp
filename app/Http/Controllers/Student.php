<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class Student extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); 
    }

    public function index() {
        
        $user = auth()->user()?->toArray();
        $students = User::All()->where('role','3');
        return view('students', compact('user','students'));

    }
}
