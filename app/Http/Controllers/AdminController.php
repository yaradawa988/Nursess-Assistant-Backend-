<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Nurse;
use App\Models\Reminder;
use App\Models\Message;
use App\Models\Evaluation;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\UserResource;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\NurseResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Auth;
class AdminController extends Controller
{
    


 /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexPatient(Request $request)
    {
        if (Auth::user()->role !== 'admin') { 
            abort(403);
        }
    
        $patients = Patient::where('role', 'patient')->get();
        if ($patients->isEmpty()) {
            return view('patient', [
                'users' => $patients,
                'message' => 'No patients found.'
            ]);
        }
    
        if ($request->expectsJson()) {
            $formattedPatients = $patients->map(function ($patient) {
                return [
                    'id' => $patient->id,
                    'name' => $patient->name,
                    'email' => $patient->email,
                    'medical_history' => $patient->medical_history,
                ];
            })->toArray();
    
            return response()->json([
                'status' => '1',
                'message' => 'Patients retrieved successfully.',
                'data' => $formattedPatients
            ], 200);
        } else {
            return view('patient', ['users' => $patients]);
        }
    }
    

    public function editPatient($id)
    {
        $patient = Patient::findOrFail($id);
        return view('editpatient', compact('patient'));
    }
    public function destroyPatient($id)
    {
    
        $patient = Patient::find($id);
        
    
        Log::info('Attempting to delete patient with ID: ' . $id);
        
       
        if (!$patient) {
            return redirect()->route('home')->with('error', 'Patient not found.');
        }

    
        
            $patient->reminders()->delete();
          
            $patient->messages()->delete();
        
            $patient->evaluations()->delete();

      
            $patient->delete();

            return redirect()->route('home')->with('message', 'Patient and associated data deleted successfully!');
        
            
            return redirect()->route('home')->with('error', 'Error deleting patient: ' . $e->getMessage());
        }
    


    


    function profile(Request $request) {
        $user = Auth::user();

        if ($request->expectsJson()) {
            return new UserResource($user);
        } else {
            return view('profile' , ['user' => $user ]);        
        }
        
    }


   




/**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexDoctor(Request $request)
    {
        if (Auth::user()->role !== 'admin') { 
            abort(403);
        }
    

        $doctors = Doctor::where('role', 'doctor')->get();
    
      
        if ($doctors->isEmpty()) {
            return view('doctor', [
                'users' => $doctors,
                'message' => 'No doctors found.'
            ]);
        }
    
        if ($request->expectsJson()) {
            return DoctorResource::collection($doctors);
        } else {
            return view('doctor', ['users' => $doctors]);
        }
    }
    


    public function destroyDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
    
        return redirect()->route('home')
        ->with('message', 'Doctor Deleted successfully!');
    }


    
    public function editdoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('editdoctor', compact('doctor'));
    }




    
  public function updatedoctor(Request $request, $id)
  {
      $request->validate([
          'name' => 'required|string|max:255',
          'email' => 'required|email|max:255|unique:doctors,email,' . $id,
       
          
      ]);
  
      
      $doctor  = Doctor::findOrFail($id);
      
      $doctor ->name = $request->name;
      $doctor ->email = $request->email;
    
  
     
     
  
      $doctor->save();
  
      return redirect()->route('home')->with('message', 'Doctor updated successfully!');
  }
  







/**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function indexNurse(Request $request)
    {
        
        if (Auth::user()->role !== 'admin') { 
            abort(403);
        }
    
       
        $nurses = Nurse::where('role', 'nurse')->get();
        if ( $nurses->isEmpty()) {
            return view('nurse', [
                'users' =>   $nurses,
                'message' => 'No nurses found.'
            ]);
        }
        if ($request->expectsJson()) {
            return NurseResource::collection($nurses);
        } else {
            return view('nurse', ['users' => $nurses]);
        }
    }





    public function destroyNurse($id)
    {
        $nurse = Nurse::findOrFail($id);
        $nurse->delete();
    
        return redirect()->route('home')
        ->with('message', 'Nurse Deleted successfully!');
    }


    
    public function editnurse($id)
    {
        $nurse = Nurse::findOrFail($id);
        return view('editnurse', compact('nurse'));
    }




    
  public function updatenurse(Request $request, $id)
  {
      $request->validate([
          'name' => 'required|string|max:255',
          'email' => 'required|email|max:255|unique:nurses,email,' . $id,
       
          
      ]);
  
      
      $nurse  = Nurse::findOrFail($id);
      
      $nurse ->name = $request->name;
      $nurse ->email = $request->email;
    
  
     
     
  
      $nurse->save();
  
      return redirect()->route('home')->with('message', 'Nurse updated successfully!');
  }
  























      
}
