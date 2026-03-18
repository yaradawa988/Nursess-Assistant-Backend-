<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reminder;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use App\Http\Resources\PatientResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Notifications\MedicationReminderNotification;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Http;

class ReminderController extends Controller
{
    public function index()
    {
        if (Auth::guard('patient')->check()) {
            $user = Auth::guard('patient')->user();
            $reminders = Reminder::where('patient_id', $user->id)
                ->orderBy('reminder_time', 'desc')
                ->get();


            if ($reminders->isEmpty()) {
                return response()->json([
                    'status' => '0',
                    'message' => 'No reminders found for this user.',
                    'reminders' => []
                ]);
            }

            return response()->json([
                'status' => '1',
                'message' => 'Reminders retrieved successfully.',
                'reminders' => $reminders
            ]);
        }

        return response()->json(['message' => 'Unauthorized'], 401);
    }



    public function store(Request $request)
    {
        if (Auth::guard('patient')->check()) {
            $user = Auth::guard('patient')->user();
            $request->validate([
                'medication_name' => 'required|string',
                'reminder_time' => 'required|date|after:now',
            ]);

            $reminder = Reminder::create([
                'patient_id' => $user->id,
                'medication_name' => $request->medication_name,
                'reminder_time' => $request->reminder_time,
            ]);

            $reminderTime = Carbon::parse($request->reminder_time);
            if ($reminderTime->isPast()) {
                return response()->json(['error' => 'Reminder time must be in the future.'], 400);
            }

            \Illuminate\Support\Facades\Artisan::call('schedule:run');

            $user->notify(new MedicationReminderNotification($request->medication_name));
            //$user->notify(new MedicationReminderNotification($reminder));

            return response()->json([
                'message' => 'Reminder set successfully.',
                'reminder' => $reminder,
            ], 201);
        }

        return response()->json(['message' => 'Unauthorized'], 401);
    }



    public function update(Request $request, $id)
    {

        if (!Auth::guard('patient')->check()) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = Auth::guard('patient')->user();
        $reminder = Reminder::findOrFail($id);


        if ($reminder->patient_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }


        $request->validate([
            'medication_name' => 'required|string',
            'reminder_time' => 'required|date|after:now',
        ]);


        $reminderTime = Carbon::parse($request->reminder_time);


        if ($reminderTime->isPast()) {
            return response()->json(['error' => 'Reminder time must be in the future.'], 400);
        }


        Notification::send($user, new MedicationReminderNotification($reminder));

        $reminder->update($request->only(['medication_name', 'reminder_time']));


        return response()->json($reminder);
    }



    public function destroy($id)
    {
        $reminder = Reminder::findOrFail($id);

        if (Auth::guard('patient')->check() && $reminder->patient_id == Auth::guard('patient')->id()) {
            $reminder->delete();

            return response()->json(['message' => 'Reminder deleted successfully']);
        }

        return response()->json(['message' => 'Unauthorized'], 401);
    }



    public function markComplete(Reminder $reminder)
    {
        if (Auth::guard('patient')->check()) {
            $user = Auth::guard('patient')->user();
            if ($reminder->patient_id === $user->id) {

                if ($reminder->update(['completed' => true])) {
                    return response()->json([
                        'message' => 'The medication has been successfully taken.',
                        'reminder' => $reminder,
                    ]);
                } else {
                    return response()->json(['error' => 'Failed to update the reminder.'], 500);
                }
            }
        }

        return response()->json(['error' => 'Unauthenticated.'], 401);
    }
    public function indexnotifications(Request $request)
    {
        if (Auth::guard('patient')->check()) {
            $user = Auth::guard('patient')->user();

            $notifications = Reminder::where('patient_id', $user->id)
                ->where('completed', true)
                ->orderBy('reminder_time', 'desc')
                ->get();

            if ($notifications->isEmpty()) {
                return response()->json([
                    'message' => ' No notifications'
                ]);
            }

            $response = [
                'message' => 'there is a reminder for your medication',
                'notifications' => $notifications->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'message' => 'reminder: ' . $notification->medication_name,
                        'medication_name' => $notification->medication_name,
                        'sent_at' => $notification->created_at->toDateTimeString()
                    ];
                })
            ];

            return response()->json($response);
        }

        return response()->json(['message' => 'Unauthorized'], 403);
    }
}