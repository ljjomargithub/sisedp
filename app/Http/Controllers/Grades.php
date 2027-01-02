<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Gradestext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class Grades extends Controller
{   
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index() {
        $user = auth()->user()?->toArray();
        $adviser = User::select('edpid', 'name')->whereIn('role', [1, 2])->pluck('name', 'edpid')->toArray();
        $myGrades = DB::table('gradestext')
                    ->join('users', 'users.edpid', '=', 'gradestext.teacher')
                    ->select('gradestext.*', 'users.name')
                    ->where('gradestext.teacher', auth()->user()->edpid)
                    ->get();
        
        $submissions = array();
        
        if (auth()->user()->role == '1') {
            $submissions = DB::table('gradestext')
                        ->join('users as teacher', 'gradestext.teacher', '=', 'teacher.edpid')
                        ->join('users as adviser', 'gradestext.adviser', '=', 'adviser.edpid')
                        ->select(
                            'gradestext.*',
                            'teacher.name as teacher_name',
                            'adviser.name as adviser_name'
                        )
                        ->where('gradestext.chair', auth()->user()->edpid)
                        ->orderBy('teacher.name')
                        ->get()
                        ->groupBy('teacher_name');
            

        }

        


        $id = 0;
        $mygrade = array('coursecode' => "",'program' => "",'yrsec' => "",'adviser' => "", 'status' => '');
        return view('grade-form', compact('user','myGrades','adviser','id','mygrade','submissions'));
    }

    public function openGrade($id) {
        
        $user = auth()->user()?->toArray();
        
        $adviser = User::select('edpid', 'name')->whereIn('role', [1, 2])->pluck('name', 'edpid')->toArray();
        
        $myGrades = DB::table('gradestext')
                    ->join('users', 'users.edpid', '=', 'gradestext.teacher')
                    ->select('gradestext.*', 'users.name')
                    ->where('gradestext.teacher', auth()->user()->edpid)
                    ->get();
        
        $mygrade = Gradestext::query()
                    ->join('users', 'users.edpid', '=', 'gradestext.teacher')
                    ->select('gradestext.*', 'users.name')
                    ->where(['gradestext.id' => $id, 'gradestext.teacher' => auth()->user()->edpid])
                    ->first()?->toArray();

        $submissions = array();
        
        if (auth()->user()->role == '1') {
            $submissions = DB::table('gradestext')
                            ->join('users as teacher', 'gradestext.teacher', '=', 'teacher.edpid')
                            ->join('users as adviser', 'gradestext.adviser', '=', 'adviser.edpid')
                            ->select(
                                'gradestext.*',
                                'teacher.name as teacher_name',
                                'adviser.name as adviser_name'
                            )
                            ->where('gradestext.chair', auth()->user()->edpid)
                            ->orderBy('teacher.name')
                            ->get()
                            ->groupBy('teacher_name');
        }

        if( empty($mygrade) ) {
            return redirect('/grades'); 
        }

        return view('grade-form', compact('user','myGrades','adviser','id','mygrade','submissions'));

    }

    public function readGrade($id) {
        
        $user = auth()->user()?->toArray();
        $id = $id;

        $myGrades = DB::table('gradestext')
                    ->join('users', 'users.edpid', '=', 'gradestext.teacher')
                    ->select('gradestext.*', 'users.name')
                    ->where('gradestext.teacher', auth()->user()->edpid)
                    ->get();

        $mygrade = Gradestext::query()
                    ->join('users', 'users.edpid', '=', 'gradestext.teacher')
                    ->select('gradestext.*', 'users.name')
                    ->where(['gradestext.id' => $id, 'gradestext.chair' => auth()->user()->edpid])
                    ->first()?->toArray();
 
        $adviser = array();

        if( empty($mygrade) ) {
            return redirect('/grades'); 
        }

        $submissions = DB::table('gradestext')
                        ->join('users as teacher', 'gradestext.teacher', '=', 'teacher.edpid')
                        ->join('users as adviser', 'gradestext.adviser', '=', 'adviser.edpid')
                        ->select(
                            'gradestext.*',
                            'teacher.name as teacher_name',
                            'adviser.name as adviser_name'
                        )
                        ->where('gradestext.chair', auth()->user()->edpid)
                        ->orderBy('teacher.name')
                        ->get()
                        ->groupBy('teacher_name');
    
        return view('grade-sheet', compact('user','myGrades','adviser','id','mygrade','submissions'));
        
    }

    public function setStatus(Request $request) {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:gradestext,id',
            'status' => 'required|in:a,v'
        ]);

          
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
 

        $validated = $validator->validated();

       Gradestext::where('id', $validated['id'])
           ->update([
                'status' => $validated['status']
         ]);

     return redirect()->back()->with('success', 'Grade status updated successfully.');
    }

    public function updateGrade(Request $request) {
        
          $validator = Validator::make($request->all(), [
                'coursecode' => 'required|string|max:255',
                'adviser'    => 'required|string|max:255',
                'program'    => 'required|string|max:255',
                'yrsec'      => 'required|string|max:255',
            ]);

            // Check validation first
            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Get validated data
            $validated = $validator->validated();

            $validated['teacher'] = auth()->user()->edpid;
            $validated['semay'] = config('sis.semyrgrade');

            echo $prg = $request['program'];
            $validated['chair'] = config("sis.programs.$prg.chair");
            
            $validated['status'] = "p";

            // Save or update
            Gradestext::updateOrCreate(
                [
                    'id' => $request['id']
                ],
                
                $validated
            );

            return redirect()->back()->with('success', 'Gradesheet saved successfully!');

        
    }
}
