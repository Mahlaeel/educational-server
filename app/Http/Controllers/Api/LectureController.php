<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use Illuminate\Http\Request;

class LectureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $id)
    {
        $lectures = Lecture::where('training_session_id', '=', $id)
        ->get();

        return response()
        ->json([
            'lectures' => $lectures
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'training_session_id' => 'required'
        ]);

        $lecture = Lecture::create([
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'training_session_id' => $request->training_session_id
        ]);

        return response()
        ->json([
            'message' => 'تم اضافة المحاضرة بنجاح',
            'lecture' => $lecture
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
            'date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
            'training_session_id' => 'required'
        ]);

        $lecture = Lecture::findOrFail($id);

        $lecture->update($data);

        return response()
        ->json([
            'message' => 'تم تعديل المحاضرة بنجاح'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lecture = Lecture::findOrFail($id);

        $lecture->delete();

        return response()
        ->json([
            'message' => 'تم حذف المحاضرة بنجاح'
        ]);
    }
}
