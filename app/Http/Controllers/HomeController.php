<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $user = auth()->user()?->toArray();

        if($user['role'] == "3") {
            return view('student-dashboard', compact('user'));
        } else {
            return view('home', compact('user'));
        }
        
    }
 
}
