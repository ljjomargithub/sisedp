<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\EnrollmentMaster;
use app\models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EnrollmentMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            EnrollmentMaster::all(),
            200
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
            'enMasterid' => 'required|string|max:255',
            'studentnumber' => 'required|string|max:255',
            'semester'      => 'required|string|max:255',
            'acadyear'      => 'required|string|max:255',
            'program'       => 'required|string|max:255',
            'yearsec'       => 'required|string|max:255',
            'name'       => 'required|string|max:255' 
        ]);

        $enrollment = EnrollmentMaster::updateOrCreate(
            [
                'enMasterid' => $validated['enMasterid']
            ],
            [
                'acadyear' => $validated['acadyear'],
                'semester' => $validated['semester'],
                'program' => $validated['program'],
                'studentnumber' => $validated['studentnumber'],
                'yearsec' => $validated['yearsec']
            ]
        );

        $user = User::updateOrCreate(
            [
                'edpid' => $validated['studentnumber']
            ],
            [

                'name' => $validated['name'],
                'email' => Str::random(10) . '@example.com',
                'password' => "sametoall",
                'role' => 3,
                'currentaddress' => $request['currentaddress'],
                'gender' => $request['gender']
                
            ]
        );

        /*
        DB::table('enrollmentmaster')->updateOrCreate(
            [
                'enMasterid' => $validated['enMasterid']
            ],
            [
                'acadyear' => $validated['acadyear'],
                'semester' => $validated['semester'],
                'program' => $validated['program'],
                'studentnumber' => $validated['studentnumber'],
                'yearsec' => $validated['yearsec'],
                'updated_at' => now() 
            ]
        );

       

        $enMasterid = $validated['enMasterid'];

        $data = [
            'acadyear' => $validated['acadyear'],
            'semester' => $validated['semester'],
            'program' => $validated['program'],
            'studentnumber' => $validated['studentnumber'],
            'yearsec' => $validated['yearsec'],
            'updated_at' => now()
        ];

        $exists = DB::table('enrollmentmaster')
            ->where('enMasterid', $enMasterid)
            ->exists();

        if ($exists) {

            DB::table('enrollmentmaster')
                ->where('enMasterid', $enMasterid)
                ->update($data);

        } else {

            $data['enMasterid'] = $enMasterid;
            $data['created_at'] = now();

            DB::table('enrollmentmaster')->insert($data);

        }

        */

        //$enrollment = EnrollmentMaster::create($validated);

        return response()->json([
            'message' => 'Enrollment created successfully.',
            'data' =>  $enrollment
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $enrollment = EnrollmentMaster::findOrFail($id);
        return response()->json($enrollment, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $enrollment = EnrollmentMaster::findOrFail($id);

        $validated = $request->validate([
            'studentnumber' => 'required|string|max:255',
            'semester'      => 'required|string|max:255',
            'acadyear'      => 'required|string|max:255',
            'program'       => 'required|string|max:255',
            'yearsec'       => 'required|string|max:255',
        ]);

        $enrollment->update($validated);

        return response()->json([
            'message' => 'Enrollment updated successfully.',
            'data' => $enrollment
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $enrollment = EnrollmentMaster::findOrFail($id);

        $enrollment->delete();

        return response()->json([
            'message' => 'Enrollment deleted successfully.'
        ], 200);
    }
}
