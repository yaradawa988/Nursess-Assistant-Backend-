<?php

namespace App\Http\Controllers;
use App\Http\Middleware\SelectUserType;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\DoctorResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
class APIAuthDoctorController extends Controller
{
   
        public function login(Request $request)
        {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
                'fcm_token' => 'nullable|string'
            ]);
        
            $doctor = Doctor::where('email', $request->email)->first();
            if (!  $doctor || ! Hash::check($request->password,   $doctor->password)) {
                return response()->json([
                    'message' => 'Invalid credentials'
                ], 401);
            }
        
           
            if ($request->filled('fcm_token')) {
                $doctor->fcm_token = $request->fcm_token;
                $doctor->save();
            }
        
            
            $token =  $doctor->createToken('authToken')->plainTextToken;
        
            return response()->json([
                'message' => 'Login successful',
                'token' => $token,
                'doctor' =>  $doctor
            ]);
        }
    public function register(Request $request)
    {
        
       
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:doctors',
            'password' => 'required|min:6',
        ]);

       
        $doctor = Doctor::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $doctor = Doctor::where('email', $request->email)->first();

    if (!$doctor || !Hash::check($request->password, $doctor->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $token = $doctor->createToken('authToken')->plainTextToken;

    return response([
        'doctor' => $doctor,
        'token' => $token
    ]);

    }
      //تسجيل خرووج
     
      public function logout()
{
    Auth::guard('doctor')->user()->tokens()->each(function ($token, $key) {
        $token->delete();
    });

    return response()->json(['message' => 'Logged out successfully']);
}
//fcm_token
public function updateFcmToken(Request $request)
{
    $request->validate([
        'fcm_token' => 'required|string',
    ]);

    $user = auth()->user();
    $user->update([
        'fcm_token' => $request->fcm_token,
    ]);

    return response()->json(['message' => 'FCM token updated successfully.']);
}
}
