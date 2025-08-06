<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quizes = Quiz::all();

        return response()
        ->json([
            'quizes' => $quizes
        ]) ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'max_score' => 'required',
            'min_score' => 'required',
            'training_session_id' => 'required',
        ]);

        $quiz = Quiz::create([
            'name' => $request->name,
            'max_score' => $request->max_score,
            'min_score' => $request->min_score,
            'training_session_id' => $request->training_session_id
        ]);

        return response()
        ->json([
            'message' => 'تم انشاء الامتحان بنجاح'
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
        $quiz = Quiz::findOrFail($id);

        $quiz->delete();

        return response()
        ->json([
            'message' => 'تم حذف الامتحان بنجاح'
        ]);
    }
}
