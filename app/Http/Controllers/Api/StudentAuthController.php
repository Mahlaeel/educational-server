<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{
    // تسجيل الدخول الخاصص بالطالب 
    public function loginStudent(Request $request) {
        $request->validate([
            'email' => 'required | email',
            'password' => 'required | string',
        ]);

        $user = User::where('email', $request->email)
        ->where('user_type', 'student')
        ->first();

        if(!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'بيانات التسجيل غير صحيحة'
            ], 401);
        }

        $token = $user->createToken('access_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    // انشاء الحساب الخاص بالطالب
    public function studentRegister(Request $request) {
        $request->validate([
            'first_name' => 'required | string',
            'last_name' => 'required | string',
            'gender' => 'required | in:male,female',
            'birthdate' => 'required | date',
            // 'balance' => 'required',
            'interest' => 'required',
            'address' => 'required',
            'username' => 'required | string',
            'email' => 'required | email',
            'password' => 'required | string',
        ]);

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'user_type' => 'student',
            'tenant_id' => null
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'gender' => $request->gender,
            'birthdate' => $request->birthdate,
            'interest' => $request->interest,
            'address' => $request->address,
            'balance' => 321
        ]);

        $token = $user->createToken('student_token')->plainTextToken;

        return response()->json([
        'message' => 'تم إنشاء الحساب بنجاح',
        'token'   => $token,
        'user'    => $user,
        'student' => $student
        ], 201);
    }
}
