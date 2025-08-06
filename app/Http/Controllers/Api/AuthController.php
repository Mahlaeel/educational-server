<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // تسجيل الدخول الخاص بالمعهد 
    public function loginInstitute(Request $request) {
        $request->validate([
            'tenant_key' => 'required | string',
            'email' => 'required | email',
            'password' => 'required | string'
        ]);

        $tenant = Tenant::where('key', $request->tenant_key)->first();
        if(!$tenant) {
            return response()->json([
                'message' => 'المعهد غير موجود'
            ], 404);
        }

        $user = User::where('tenant_id', $tenant->id)
        ->where('email', $request->email)
        ->whereIn('user_type', ['intitute', 'teacher'])
        ->first();

        if(!$user || !User::where($request->password, $user->password)) {
            return response()->json([
                'message' => 'بيانات التسجيل غير صحيحة',
            ], 401);
        }
        if($user->user_type === 'intitute'){
        $user->load([
            'institute',
        ]);
        }else {
            $user->load(
                'teacher'
            );
        }

        $token = $user->createToken('access_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'tenant' => $tenant
        ]);

    }

    public function logout(Request $request) {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'تم سجيل الخروج بنجاح'
        ]);
    }

}
