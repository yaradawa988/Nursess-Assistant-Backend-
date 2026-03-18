<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SelectUserType;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Nurse;
use App\Models\Reminder;
use App\Models\Message;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\PatientResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use Illuminate\Validation\Rule;
use App\Services\FCM;


class MessageController extends Controller
{
    public function sendMessage(Request $request)
    {
        if (Auth::guard('nurse')->check()) {
            $user = Auth::guard('nurse')->user();

            $request->validate([
                'patient_id' => 'required|exists:patients,id',
                'reminder_id' => 'required|exists:reminders,id',
                'message' => 'required|string',
            ]);

            $reminder = Reminder::find($request->reminder_id);

            if (!$reminder) {
                return response()->json([
                    'status' => '0',
                    'message' => 'No reminder found.'
                ], 404);
            }
            $patient = Patient::find($request->patient_id);
            if ($patient && $patient->fcm_token) {
                try {
                    $fcmResponse = FCM::sendNotification(
                        $patient->fcm_token,
                        'New Message',
                        $request->message,
                        'Reminder message patient'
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
            Message::create([
                'nurse_id' => $user->id,
                'patient_id' => $request->patient_id,
                'reminder_id' => $reminder->id,
                'message' => $request->message,
                'medication_name' => $reminder->medication_name,
                'reminder_time' => $reminder->reminder_time,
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


            $message = Message::find($id);


            if ($message && $message->patient_id === $user->id) {
                $message->is_read = true;
                $message->save();

                return response()->json(['message' => 'Message marked as read successfully.'], 200);
            }

            return response()->json(['error' => 'Message not found or does not belong to you.'], 404);
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }

    public function getMessagesForPatient(Request $request)
    {
        if (Auth::guard('patient')->check()) {
            $patient_id = Auth::guard('patient')->user()->id;
            $messages = Message::where('patient_id', $patient_id)
                ->with(['nurse', 'patient', 'reminder'])
                ->get();

            if ($messages->isEmpty()) {
                return response()->json([
                    'status' => 0,
                    'message' => 'No messages or reminders found for this patient.',
                    'data' => []
                ], 404);
            }


            $formattedMessages = $messages->map(function ($message) {
                return [
                    'id' => $message->id,
                    'nurse' => [
                        'id' => $message->nurse->id,
                        'name' => $message->nurse->name,
                        'email' => $message->nurse->email,

                    ],
                    'patient' => [
                        'id' => $message->patient->id,
                        'name' => $message->patient->name,
                        'email' => $message->patient->email,

                    ],
                    'reminder' => $message->reminder ? [
                        'id' => $message->reminder->id,
                        'medication_name' => $message->reminder->medication_name,
                        'reminder_time' => $message->reminder->reminder_time ? \Carbon\Carbon::parse($message->reminder->reminder_time)->toDateTimeString() : null,

                    ] : null,
                    'message' => $message->message,
                    'is_read' => $message->is_read,
                    'created_at' => $message->created_at->toDateTimeString(),
                    'updated_at' => $message->updated_at->toDateTimeString(),
                ];
            })->toArray();

            return response()->json([
                'status' => 1,
                'message' => 'Messages retrieved successfully.',
                'messages' => $formattedMessages,
            ], 200);
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }
}