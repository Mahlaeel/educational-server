<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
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
            'status' => 'required',
            'student_id' => 'required',
            'lecture_id' => 'required'
        ]);

        $attendance = Attendance::create([
            'status' => $request->status,
            'student_id' => $request->student_idl,
            'lecture_id' => $request->lecture_id
        ]);

        return response()
        ->json([
            'attendance' => $attendance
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
        $data = $request->validate([
            'status' => 'required',
        ]);

        $attendance = Attendance::findOrFail($id);

        $attendance->update($data);

        return response()
        ->json([
            'message' => 'تم تعديل حضور الطالب',
            'attendamce' => $attendance
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
