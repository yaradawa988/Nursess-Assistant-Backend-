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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function addMedicalHistory(Request $request)
    {
        
        if (Auth::guard('patient')->check()) {
            $user = Auth::guard('patient')->user();
            $request->validate([
                'medical_history' => 'required|string',
            ]);

            $user->medical_history = $request->medical_history;
            $user->save();

            return response()->json(['message' => 'Medical history added successfully'], 200);
        }

        return response()->json(['message' => 'Unauthorized'], 401);
    }
    public function uploadDocuments(Request $request)
    {
        if (Auth::guard('patient')->check()) {
            $user = Auth::guard('patient')->user();
    
            $request->validate([
                'medical_file' => 'required|file|mimes:pdf',
            ]);
    
            if ($request->hasFile('medical_file')) {
                $path = $request->file('medical_file')->store('pdf', 'public');
    
                
                $user->medical_file = $path;
                $user->save();
    
               
                return response()->json([
                    'message' => 'Medical file uploaded successfully',
                    'path' => asset('storage/' . $path)
                ], 200);
            }
    
            return response()->json(['message' => 'No medical file uploaded'], 400);
        }
    
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    public function Profile(Request $request)
{

    $validator = Validator::make($request->all(), [
        'id' => 'required|exists:patients,id',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()], 400);
    }

    if (Auth::guard('patient')->check()) {
        $user = Auth::guard('patient')->user();
        if ($user->id == $request->id) {
            $medicalFileUrl = $user->medical_file ? asset('storage/' . $user->medical_file) : null;
            return response()->json([
                'message' => 'Display user profile successfully',
                'patient' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'medical_history' => $user->medical_history,
                    'medical_file' => $medicalFileUrl,
                ],
            ]);
        }
    }

    return response()->json(['message' => 'Unauthorized'], 403);
}






public function update(Request $request)
{
    if (Auth::guard('patient')->check()) {
        $user = Auth::guard('patient')->user();

        $validated = $request->validate([
            'id' => 'required|exists:patients,id',
            'name' => ['string', 'max:255'],
            'email' => ['string', 'email', 'max:255', Rule::unique('patients')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6'],
            'medical_history' => 'nullable|string',
            'medical_file' => 'nullable|file|mimes:pdf',
        ]);

        $user->name = $request->input('name', $user->name);
        $user->email = $request->input('email', $user->email);
        $user->medical_history = $request->input('medical_history', $user->medical_history);

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        if ($request->hasFile('medical_file')) {
            if ($user->medical_file) {
                Storage::disk('public')->delete($user->medical_file);
            }
            
            $path = $request->file('medical_file')->store('pdf', 'public');
            $user->medical_file = $path;
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully',
            'data' => [
                'role' => $user->role,
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'password'=> $user->password,
                'medical_history' => $user->medical_history,
                'medical_file' => asset('storage/' . $user->medical_file),
            ],
        ], 200);
    } else {
        return response()->json(['message' => 'Unauthorized'], 403);
    }
}

    

public function delete()
{
    if (Auth::guard('patient')->check()) {
        $user = Auth::guard('patient')->user();
    
        $user->delete();

        return response()->json(['message' => 'Profile deleted successfully']);
    } else {
        return response()->json(['message' => 'Unauthorized'], 403);
    }
}
}