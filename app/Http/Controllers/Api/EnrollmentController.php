<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'training_session_id' => 'required',
            'student_id' => 'required'
        ]);

        $enrollment = Enrollment::create([
            'training_session_id' => $request->training_session_id,
            'student_id' => $request->student_id
        ]);

        return response()
        ->json([
            'message' => 'تم التسجيل على الدورة بنجاح',
            'enrollment' => $enrollment
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
