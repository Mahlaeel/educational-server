<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with('user')
        ->whereHas('user', function ($q) {
            $q->where('tenant_id', app('currentTenant')->id);
        })
        ->get();

        return response()
        ->json([
            'students' => $students
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'username' => 'required',
            'address' => 'required',
            'gender' => 'required',
            'birthdate' => 'required',
            'interest' => 'required',
            'email' => 'required',
            'tenant_id' => 'required',
            'user_type' => 'required',
            'password' => 'required',
            'balance' => 'required'
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
            'user_type' => $request->user_type,
            'tenant_id' => $request->tenant_id
        ]);

        $student = Student::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'address' => $request->address,
            'interest' => $request->interest,
            'user_id' => $user->id,
            'balance' => $request->balance,
            'birthdate' => $request->birthdate
        ]);

        $student->load('user');

        return response()
        ->json([
            'student' => $student,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::findOrFail($id);
        $student->load('user');

        return response()
        ->json([
            'student' => $student,
        ]);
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
        $student = Student::findOrFail($id);
        $user = User::findOrFail($student->user_id);

        $student->delete();
        $user->delete();

        return response()
        ->json([
            'message' => 'تم حذف الطالب بنجاح'
        ]);
    }
}
