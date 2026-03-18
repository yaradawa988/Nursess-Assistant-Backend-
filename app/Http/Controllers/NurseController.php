<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SelectUserType;
use App\Http\Controllers\Controller;
use App\Models\Nurse;
use App\Models\Patient;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\NurseResource;
use App\Http\Resources\PatientResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Reminder;
class NurseController extends Controller
{
    public function Profile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:nurses,id',
           
        ]);
    
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
    
        if (Auth::guard('nurse')->check()) {
            $user = Auth::guard('nurse')->user();
            if ($user->id == $request->id) {
            if ($request->expectsJson()) {
                return new NurseResource($user);
                //return response()->json(['message' => 'Display user profile successfully',]);
            }
        } }else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }


    

    public function update(Request $request)
    {
        if (Auth::guard('nurse')->check()) {
            $user = Auth::guard('nurse')->user();
    
            $validated = $request->validate([
                 'id' => 'required|exists:nurses,id',
                'name' => ['string', 'max:255'],
                'email' => ['string', 'email', 'max:255', Rule::unique('nurses')->ignore($user->id)],
                'password' => ['nullable', 'string', 'min:6'],
            ]);
    
            $user->name = $request->input('name', $user->name);
            $user->email = $request->input('email', $user->email);
    
            if ($request->has('password')) {
                $user->password = bcrypt($request->password);
            }
    
            $user->save();
    
            return response()->json(['message' => 'Profile updated successfully', 'data' => new NurseResource($user)], 201);
        } else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }
    

    

public function delete()
{
    if (Auth::guard('nurse')->check()) {
        $user = Auth::guard('nurse')->user();

        $user->delete();

        return response()->json(['message' => 'Profile deleted successfully']);
    } else {
        return response()->json(['message' => 'Unauthorized'], 403);
    }
}



// Index all reminders for nurses


public function indexReminder(Request $request)
{

    if (Auth::guard('nurse')->check()) {
        $user = Auth::guard('nurse')->user();
        
      
        $reminders = Reminder::with('patient')
                             ->orderBy('reminder_time', 'desc')
                             ->get();
        
        if ($reminders->isEmpty()) {
            return response()->json([
                'status' => 0,
                'message' => 'No reminders found for this user.',
                'reminders' => []
            ]);
        }
        
        
        $remindersData = $reminders->map(function ($reminder) {
            return [
                'patient_id' => $reminder->patient_id,
                'patient_name' => $reminder->patient ? $reminder->patient->name : 'Unknown', 
                'reminder_id' => $reminder->id,
                'medication_name' => $reminder->medication_name,
                'reminder_time' => $reminder->reminder_time,
                'completed' => $reminder->completed
            ];
        });

     
        return response()->json([
            'status' => 1,
            'message' => 'Reminders retrieved successfully.',
            'reminders' => $remindersData
        ]);
    }

    
    return response()->json(['message' => 'Unauthorized'], 401);
}







public function indexPatientReminder(Request $request)
{
    
    if (Auth::guard('nurse')->check()) {
        $user = Auth::guard('nurse')->user();

       
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:patients,id',
        ]);

      
        if ($validator->fails()) {
            return response()->json([
                'status' => 0,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

      
        $patientId = $request->input('id');

      
        $reminders = Reminder::with('patient') 
                             ->where('patient_id', $patientId)
                             ->orderBy('reminder_time', 'desc')
                             ->get();

        
        if ($reminders->isEmpty()) {
            return response()->json([
                'status' => 0,
                'message' => 'No reminders found for this patient.',
                'reminders' => []
            ]);
        }

       
        $remindersData = $reminders->map(function ($reminder) {
            return [
                'reminder_id' => $reminder->id,
                'patient_id' => $reminder->patient_id,
                'patient_name' => optional($reminder->patient)->name ?? 'Unknown', 
                'medication_name' => $reminder->medication_name,
                'reminder_time' => $reminder->reminder_time,
                'completed' => $reminder->completed,
            ];
        });

       
        return response()->json([
            'status' => 1,
            'message' => 'Reminders retrieved successfully.',
            'reminders' => $remindersData
        ]);
    }

    
    return response()->json(['status' => 0, 'message' => 'Unauthorized'], 401);
}



//index info patient to nurse
public function index(Request $request)
    {
        if (Auth::guard('nurse')->check()) {
            $nurse = Auth::guard('nurse')->user();

           
            $patients = Patient::where('role', 'patient')->get();

          
            if ($patients->isEmpty()) {
                return response()->json([
                    'status' => '0',
                    'message' => 'No patients found for this nurse.',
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
            }

            
            return response()->json($patients, 200);
        }

        return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
    }

}