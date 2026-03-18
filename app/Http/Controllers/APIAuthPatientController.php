<?php

namespace App\Http\Controllers;
use App\Http\Middleware\SelectUserType;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\PatientResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;

class APIAuthPatientController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'fcm_token' => 'nullable|string'
        ]);
    
        $patient = Patient::where('email', $request->email)->first();
    
        if (! $patient || ! Hash::check($request->password, $patient->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }
    
    
        if ($request->filled('fcm_token')) {
            $patient->fcm_token = $request->fcm_token;
            $patient->save();
        }
    
        
        $token = $patient->createToken('authToken')->plainTextToken;
    
        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'patient' => $patient
        ]);
    }
    
    public function register(Request $request)
    {
        
        
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:patients',
            'password' => 'required|min:6',
        ]);

       
        $patient = Patient::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $patient = Patient::where('email', $request->email)->first();

    if (!$patient || !Hash::check($request->password, $patient->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $token = $patient->createToken('authToken')->plainTextToken;

    return response([
        'patient' => $patient,
        'token' => $token
    ]);

    }
      //تسجيل خرووج
     
      public function logout()
{
    Auth::guard('patient')->user()->tokens()->each(function ($token, $key) {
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
