<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\StudentOtpMail;
use App\Models\Otp;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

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

        $otpCode = rand(100000, 999999);

        Otp::create([
            'email' => $request->email,
            'otp_code' => $otpCode,
            'expires_at'=> Carbon::now()->addMinutes(5),
            'payload'=> $request->all()
        ]);

        Mail::to($request->email)->send(new StudentOtpMail($otpCode));

        return response()->json([
            'message' => 'تم إرسال كود التحقق إلى بريدك الإلكتروني. صالح لمدة 5 دقائق.'
        ]);
    }

    public function resendOtp(Request $request) {
        $request-> validate([
            'email' => 'required|email'
        ]);

        $otp = Otp::where('email', $request->email)->first();

        if (!$otp) {
            return response()->json([
                'message' => 'لا يوجد طلب تسجيل مرتبط بهذا البريد الالكتروني'
            ], 404);
        }

        $lastSent = $otp->updated_at;

        if ($lastSent && $lastSent->diffInSeconds(now()) < 60) {
            $secondsLeft = 60 - $lastSent->diffInSeconds(now());

            return response()->json([
                'message' => "يمكنك إعادة طلب الرمز بعد {$secondsLeft} ثانية"
            ], 429);
        }

        $otpCode  = rand(100000, 999999);

        $otp->update([
            'otp_code' => $otpCode,
            'expires_at' => now()->addMinutes(5),
            'updated_at' => now()
        ]);

        Mail::to($request->email)->send(new StudentOtpMail($otpCode));

        return response()->json([
        'message' => 'تم إرسال رمز تحقق جديد إلى بريدك الإلكتروني. صالح لمدة 5 دقائق.'
        ]);

    }


    public function verifyOtp(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'otp_code' => 'required|digits:6'
        ]);


        $otp = Otp::where('email', $request->email)
                ->where('otp_code', $request->otp_code)
                ->first();

        if (!$otp) {
            return response()->json(['message' => 'كود غير صحيح'], 400);
        }

        if (now()->greaterThan($otp->expires_at)) {
            return response()->json(['message' => 'انتهت صلاحية الكود'], 400);
        }

        $data = $otp->payload;

        // Code bellow moved from studentRegister function because here we actually register
        // Note: you can change function's name later ...

        $user = User::create([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'user_type' => 'student',
            'tenant_id' => null
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'gender' => $data['gender'],
            'birthdate' => $data['birthdate'],
            'interest' => $data['interest'],
            'address' => $data['address'],
            'balance' => 321
        ]);

        $otp->delete();

        $token = $user->createToken('student_token')->plainTextToken;

        return response()->json([
        'message' => 'تم إنشاء الحساب بنجاح',
        'token'   => $token,
        'user'    => $user,
        'student' => $student
        ], 201);
    }

}
