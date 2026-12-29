<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\OJT;
use PhpOffice\PhpWord\TemplateProcessor;

class Student extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); 
    }

    public function index() {
        
        $user = auth()->user()?->toArray();
        $students = User::All()->where('role','3')?->toArray();
        return view('students', compact('user','students'));

    }

    public function home() {
        
        $user = auth()->user()?->toArray();
        return view('student-dashboard', compact('user'));

    }

    public function ojtform() {

        $user = auth()->user()?->toArray();

        $ojtData = Ojt::where('studentid', auth()->user()->edpid)->first()?->toArray();
        
        $ojtData['currentaddress'] = empty($ojtData['currentaddress'])
                                    ? $user['currentaddress']
                                    : ($ojtData['currentaddress'] ?? '');
        
        $ojtData['fullname'] = auth()->user()->name;
        return view('student-ojt', compact('user','ojtData'));

    }

    public function exportOJTMOA(Request $request) {

        $ojtData = Ojt::where('studentid', auth()->user()->edpid)
                        ->first()?->toArray() ?? [];
        
        // 1. Load your Word template
        $templatePath = storage_path('app/templates/OJT-MOA.docx');
        $templateProcessor = new TemplateProcessor($templatePath);

        // 2. Replace placeholders with your form or database data
        $templateProcessor->setValue('fullname', $ojtData['fullname'] ?? '');
        $templateProcessor->setValue('currentaddress', $ojtData['currentaddress'] ?? '');
        $templateProcessor->setValue('companyname', $ojtData['CompanyName'] ?? '');
        $templateProcessor->setValue('companyaddress', $ojtData['CompanyAddress'] ?? '');
        $templateProcessor->setValue('ojtcoordinator', $ojtData['cmpcoorfn'] ?? '');
        $templateProcessor->setValue('ojtcoorjobdescription', $ojtData['cmpcoorjp'] ?? '');
        $templateProcessor->setValue('guardian', $ojtData['guardian'] ?? '');

        // 3. Save the filled document temporarily and download it
        $fileName = 'MOA_NCC_OJT-' . time() . '.docx';
        $outputPath = storage_path('app/public/' . $fileName);
        $templateProcessor->saveAs($outputPath);

        return response()->download($outputPath)->deleteFileAfterSend(true);
    }

    public function AddOJT(Request $request) {
        $validated = $request->validate([
            //'title'           => 'required|string|max:255',
            
            'endrecpfn'       => 'required|string|max:255',
            'endrecpjp'       => 'required|string|max:255',
            'messgracc'       => 'nullable|string|max:255',

            'CompanyName'     => 'required|string|max:255',
            'CompanyAddress'  => 'required|string|max:500',
            'cmpcoorfn'       => 'required|string|max:255',
            'cmpcoorjp'       => 'required|string|max:255',
            'guardian'        => 'required|string|max:255',

            'currentaddress'  => 'required|string|max:255'

        ]);

        $validated['title'] = "";
        $validated['Gender'] = (auth()->user()->gender == "1") ? "Male" : "Female";
        $validated['fullname'] = auth()->user()->name;
        
        $validated = array_map(function ($value) {
            return is_string($value) ? strtoupper($value) : $value;
        }, $validated);

        $validated['messgracc'] = strtolower($validated['messgracc']);

        $program = User::query()
                ->join('enrollmentmaster', 'users.edpid', '=', 'enrollmentmaster.studentnumber')
                ->where('users.id', auth()->id())
                ->select('enrollmentmaster.program'); 

        
        $validated['program'] = $program->value('enrollmentmaster.program');
        $validated['semay'] = config('sis.sem') . config('sis.acyr');
        
         
        
        Ojt::updateOrCreate(
            [
                'studentid' => auth()->user()->edpid
            ],
            $validated
        );

        return redirect()->back()->with('success', 'OJT record successfully saved!');
        
    }

    public function ojtlist() {
        $user = auth()->user()?->toArray();
        $ojts = $ojts = Ojt::join('users', 'ojt.studentid', '=', 'users.edpid')
                            ->select('ojt.*', 'users.photo_path')
                            ->orderBy('ojt.CompanyName', 'desc')
                            ->get();
        return view('students-ojtlist', compact('user','ojts'));
    }

}
