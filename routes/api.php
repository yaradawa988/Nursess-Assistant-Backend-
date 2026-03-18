<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\APIAuthPatientController;
use App\Http\Controllers\APIAuthNurseController;
use App\Http\Controllers\APIAuthDoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\NurseController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\EvaluationController;



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::middleware('auth:sanctum')->get('/patient', function (Request $request) {
    return $request->patient();
});

Route::middleware('auth:sanctum')->get('/nurse', function (Request $request) {
    return $request->nurse();
});
Route::middleware('auth:sanctum')->get('/doctor', function (Request $request) {
    return $request->doctor();
});
Route::post('/select-user-type', [UserController::class, 'selectUserType'])->middleware('SelectUserType');


////////////////////////////////////

    // Routes for login and register


    Route::post('/patient/login', [APIAuthPatientController::class, 'login']);
    Route::post('/nurse/login', [APIAuthNurseController::class, 'login']);
    Route::post('/doctor/login', [APIAuthDoctorController::class, 'login']);


    Route::post('/patient/register', [APIAuthPatientController::class, 'register']);
    Route::post('/nurse/register', [APIAuthNurseController::class, 'register']);
    Route::post('/doctor/register', [APIAuthDoctorController::class, 'register']);


    //routs for logout
    Route::middleware('auth:patient')->post('/patient/logout ', [APIAuthPatientController::class, 'logout']);
    Route::middleware('auth:nurse')->post('/nurse/logout', [APIAuthNurseController::class, 'logout']);
    Route::middleware('auth:doctor')->post('/doctor/logout', [APIAuthDoctorController::class, 'logout']);
 

    Route::middleware(['auth:sanctum'])->group(function()
    { 

        //profile
        Route::post('/patients',[PatientController::class,'profile'])->middleware('auth:patient');
        Route::post('/doctors',[DoctorController::class,'profile'])->middleware('auth:doctor');
        Route::post('/nurses',[NurseController::class,'profile'])->middleware('auth:nurse');

       // update profile
        Route::post('/patient/update-profile', [PatientController::class, 'update'])->middleware('auth:patient');
        Route::post('/doctor/update-profile', [DoctorController::class, 'update'])->middleware('auth:doctor');
        Route::post('/nurse/update-profile', [NurseController::class, 'update'])->middleware('auth:nurse');

       //patient srevices
        Route::post('/add-medical-history', [PatientController::class, 'addMedicalHistory'])->middleware('auth:patient');
        Route::post('/upload-documents', [PatientController::class, 'uploadDocuments'])->middleware('auth:patient');



        //reminder
        Route::get('/reminders', [ReminderController::class, 'index'])->middleware('auth:patient');
        Route::post('/reminders', [ReminderController::class, 'store'])->middleware('auth:patient');
        Route::put('/reminders/{id}', [ReminderController::class, 'update'])->middleware('auth:patient');
        Route::delete('/reminders/{id}', [ReminderController::class, 'destroy'])->middleware('auth:patient');
        //Route::post('/patient/reminders/{id}/complete', [ReminderController::class, 'markComplete'])->middleware('auth:patient');
        //Route::get('nurse/reminders', [ReminderController::class, 'indexAllPatientsReminders'])->middleware('auth:nurse');

        //nurse
        Route::middleware('auth:nurse')->get('/nurse/patients', [NurseController::class, 'index']);

        Route::get('nurse/reminders', [NurseController::class, 'indexReminder'])->middleware('auth:nurse');
        Route::get('nurse/patient-reminders', [NurseController::class, 'indexPatientReminder'])->middleware('auth:nurse');

        //message
        Route::post('nurse/send-message', [MessageController::class, 'sendMessage'])->middleware('auth:nurse');
        Route::post('/patient/messages/{id}/read', [MessageController::class, 'markAsRead'])->middleware('auth:patient');
        Route::get('/patient/messages', [MessageController::class, 'getMessagesForPatient'])->middleware('auth:patient');


        //Doctor
        
        Route::get('/patients', [DoctorController::class, 'Patients'])->middleware('auth:doctor');
        Route::post('doctor/send-evaluation', [EvaluationController::class, 'sendEvaluation'])->middleware('auth:doctor');
        Route::post('/patient/evaluations/{id}/read', [EvaluationController::class, 'markAsRead'])->middleware('auth:patient');
        Route::get('/patient/evaluations', [EvaluationController::class, 'getEvaluationsForPatient'])->middleware('auth:patient');

    });

        Route::middleware('auth:patient')->group(function () {
        Route::post('patient/reminders/{reminder}/complete', [ReminderController::class, 'markComplete']);
        Route::get('patient/notifications', [ReminderController::class, 'indexnotifications']);
    });
    