<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SelectUserType;
use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\DoctorResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function Profile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:doctors,id',
           
        ]);
    
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
    
        if (Auth::guard('doctor')->check()) {
            $user = Auth::guard('doctor')->user();
            if ($user->id == $request->id) {
            if ($request->expectsJson()) {
                return new DoctorResource($user);
                //return response()->json(['message' => 'Display user profile successfully',]);
            }
        } }else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }


    

    public function update(Request $request)
    {
        if (Auth::guard('doctor')->check()) {
            $user = Auth::guard('doctor')->user();
    
            $validated = $request->validate([
                 'id' => 'required|exists:doctors,id',
                'name' => ['string', 'max:255'],
                'email' => ['string', 'email', 'max:255', Rule::unique('doctors')->ignore($user->id)],
                'password' => ['nullable', 'string', 'min:6'],
            ]);
    
            $user->name = $request->input('name', $user->name);
            $user->email = $request->input('email', $user->email);
    
            if ($request->has('password')) {
                $user->password = bcrypt($request->password);
            }
    
            $user->save();
    
            return response()->json(['message' => 'Profile updated successfully', 'data' => new DoctorResource($user)], 201);
        } else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }
    

    

public function delete()
{
    if (Auth::guard('doctor')->check()) {
        $user = Auth::guard('doctor')->user();

        $user->delete();

        return response()->json(['message' => 'Profile deleted successfully']);
    } else {
        return response()->json(['message' => 'Unauthorized'], 403);
    }
}

public function Patients(Request $request)
{
    if (Auth::guard('doctor')->check()) {
        $doctor = Auth::guard('doctor')->user();
        $patients = Patient::all();

        if ($patients->isEmpty()) {
            return response()->json([
                'status' => '0',
                'message' => 'No patients found.',
                'data' => []
            ], 200);
        }

        if ($request->expectsJson()) {
            $formattedPatients = $patients->map(function ($patient) {
                return [
                    'id' => $patient->id,
                    'name' => $patient->name,
                    'email' => $patient->email,
                    'medical_history' => $patient->medical_history,
                    'medical_file' => asset('storage/' . $patient->medical_file),
                ];
            })->toArray(); 

            return response()->json([
                'status' => '1',
                'message' => 'Patients retrieved successfully.',
                'data' => $formattedPatients
            ], 200);
        } else {
            return response()->json([
                'status' => '0',
                'message' => 'Request does not expect JSON response.'
            ], 400);
        }
    } else {
        return response()->json([
            'status' => '0',
            'message' => 'Unauthorized.'
        ], 401);
    }
}}