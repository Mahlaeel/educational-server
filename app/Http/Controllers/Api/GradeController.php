<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $id)
    {
        $grades = Grade::where('student_id', '=', $id)
        ->get();

        return response()
        ->json([
            'grades' => $grades
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'score' => 'required',
            'student_id' => 'required',
            'quiz_id' => 'required',
        ]);

        $grade = Grade::create([
            'score' => $request->score,
            'student_id' => $request->student_id,
            'quiz_id' => $request->quiz_id,
        ]);

        return response()
        ->json([
            'message' => 'تم وضع العلامة بنجاح',
            'grade' => $grade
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
