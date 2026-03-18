<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('/profile',[AdminController::class,'profile'])->name('profile');



Route::delete('/patients/{id}', [AdminController::class, 'destroyPatient'])->name('patients.destroy');
Route::delete('/doctors/{id}', [AdminController::class, 'destroyDoctor'])->name('doctors.destroy');
Route::delete('/nurses/{id}', [AdminController::class, 'destroyNurse'])->name('nurses.destroy');

Route::put('/patients/{id}', [AdminController::class, 'updatePatient'])->name('updatePatient');
Route::put('/nurses/{id}', [AdminController::class, 'updatenurse'])->name('updatenurse');
Route::put('/doctors/{id}', [AdminController::class, 'updatedoctor'])->name('updatedoctor');

Route::get('/patients/{id}/edit', [AdminController::class, 'editPatient'])->name('editpatient');
Route::get('/doctors/{id}/edit', [AdminController::class, 'editdoctor'])->name('editdoctor');
Route::get('/nurses/{id}/edit', [AdminController::class, 'editnurse'])->name('editnurse');





Route::get('/users', [AdminController::class, 'indexPatient']);
Route::get('/doctors', [AdminController::class, 'indexDoctor']);
Route::get('/nurses', [AdminController::class, 'indexNurse']);

