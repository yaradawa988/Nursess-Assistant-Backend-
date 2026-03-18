<?php

namespace App\Http\Controllers;
use App\Http\Middleware\SelectUserType;
use App\Http\Controllers\Controller;
use App\Models\Nurse;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\NurseResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
class APIAuthNurseController extends Controller
{
    

        public function login(Request $request)
        {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
                'fcm_token' => 'nullable|string'
            ]);
        
            $nurse = Nurse::where('email', $request->email)->first();
            if (!  $nurse || ! Hash::check($request->password,  $nurse->password)) {
                return response()->json([
                    'message' => 'Invalid credentials'
                ], 401);
            }
        
            
            if ($request->filled('fcm_token')) {
                $nurse->fcm_token = $request->fcm_token;
                $nurse->save();
            }
        
            
            $token = $nurse->createToken(' authToken')->plainTextToken;
        
            return response()->json([
                'message' => 'Login successful',
                'token' => $token,
                'nurse' =>  $nurse
            ]);
        }
    public function register(Request $request)
    {
        
       
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:nurses',
            'password' => 'required|min:6',
        ]);

      
        $nurse = Nurse::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $nurse = Nurse::where('email', $request->email)->first();

    if (!$nurse|| !Hash::check($request->password, $nurse->password)) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }

    $token = $nurse->createToken('authToken')->plainTextToken;

    return response([
        'nurse' => $nurse,
        'token' => $token
    ]);

    }
      //تسجيل خرووج
     
      public function logout()
{
    Auth::guard('nurse')->user()->tokens()->each(function ($token, $key) {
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
