<?php

namespace App\Http\Controllers;


use App\Http\Middleware\SelectUserType;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\PatientResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\log;
use Illuminate\Validation\Rule;
use App\Services\FCM;

class EvaluationController extends Controller
{
    public function sendEvaluation(Request $request)
    {
        if (Auth::guard('doctor')->check()) {
            $user = Auth::guard('doctor')->user();

            $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'message' => 'required|string',
            ]);

            $patient = Patient::find($request->patient_id);

            if (!$patient) {
                return response()->json([
                    'status' => '0',
                    'message' => 'No patient found.',
                ], 404);
            }

            if ($patient && $patient->fcm_token) {
                try {
                    $fcmResponse = FCM::sendNotification(
                        $patient->fcm_token,
                        'New Message',
                        $request->message,
                        'Evaluation message patient'
                    );

                    
                    if (isset($fcmResponse['name'])) {
               
                        Log::info('FCM notification sent: ' . $fcmResponse['name']);
                    } else {
                        
                        Log::error('FCM notification failed: ' . json_encode($fcmResponse));
                    }

                } catch (\Exception $e) {
                   
                    Log::error('FCM notification exception: ' . $e->getMessage());
                }
            }
            Evaluation::create([
                'doctor_id' => $user->id,
                'patient_id' => $request->patient_id,
                'message' => $request->message,
            ]);

            return response()->json([
                'status' => '1',
                'message' => 'Message sent successfully.',
                'data' => [
                    'message' => $request->message,
                ]
            ], 201);
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }
    public function markAsRead(Request $request, $id)
    {

        if (Auth::guard('patient')->check()) {
            $user = Auth::guard('patient')->user();


            $evaluation = Evaluation::find($id);


            if ($evaluation && $evaluation->patient_id === $user->id) {
                $evaluation->is_read = true;
                $evaluation->save();

                return response()->json(['message' => 'evaluation marked as read successfully.'], 200);
            }

            return response()->json(['error' => 'evaluation not found or does not belong to you.'], 404);
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }


    public function getEvaluationsForPatient(Request $request)
    {

        if (Auth::guard('patient')->check()) {
            $patient_id = Auth::guard('patient')->user()->id;


            $evaluations = Evaluation::where('patient_id', $patient_id)->get();


            if ($evaluations->isEmpty()) {
                return response()->json([
                    'status' => 0,
                    'message' => 'No evaluations found for this patient.'
                ], 404);
            }
            $patient = Patient::find($patient_id);
            return response()->json([
                'status' => 1,
                'patient' => [
                    'patient_id' => $patient->id,
                    'name' => $patient->name,
                    'email' => $patient->email,
                    'medical_history' => $patient->medical_history,
                    'medical_file' => $patient->medical_file,
                ],
                'evaluations' => $evaluations,
            ], 200);
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }


}
