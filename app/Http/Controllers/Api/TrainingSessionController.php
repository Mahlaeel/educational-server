<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrainingSession;
use Illuminate\Http\Request;

class TrainingSessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function instituteIndex(){
        $sessions = TrainingSession::with('course')
        ->whereHas('course', function ($q) {
            $q->where('tenant_id', app('currentTenant')->id);
        })
        ->get();
        return response()
        ->json([
            'sessions' => $sessions
        ]);
    }

    public function studentIndex() {
        $sessions = TrainingSession::with('course')
        ->get();

        return response()
        ->json([
            'sessions' => $sessions
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'price' => 'required',
            'available_seats' => 'required',
            'min_seats' => 'required',
            'number_of_lectures' => 'required',
            'duration' => 'required',
            'status' => 'required',
            'course_id' => 'required',
            'classroom_id' => 'required',
            'teacher_id' => 'required',
        ]);

        $session = TrainingSession::create([
            'price' => $request->price,
            'available_seats' => $request->available_seats,
            'min_seats' => $request->min_seats,
            'number_of_lectures' => $request->number_of_lectures,
            'duration' => $request->duration,
            'status' => $request->status,
            'course_id' => $request->course_id,
            'classroom_id' => $request->classroom_id,
            'teacher_id' => $request->teacher_id
        ]);

        return response()
        ->json([
            'message' => 'تم اضافة الدورة بنجاح',
            'session' => $session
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
            'price' => 'required',
            'available_seats' => 'required',
            'min_seats' => 'required',
            'number_of_lectures' => 'required',
            'duration' => 'required',
            'status' => 'required',
            'course_id' => 'required',
            'classroom_id' => 'required',
            'teacher_id' => 'required',
        ]);

        $session = TrainingSession::findOrFail($id);

        $session->update($data);

        return response()
        ->json([
            'message' => 'تم تعديل الدورة بنجاح',
            'session' => $session
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $session = TrainingSession::findOrFail($id);

        $session->delete();

        return response()
        ->json([
            'message' => 'تم حذف الدورة بنجاح'
        ]);
    }
}
