<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Patient extends Authenticatable
{
    use HasFactory, Notifiable,HasApiTokens;


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = "patients";
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'medical_history',
        'medical_file',
        'fcm_token'
    ];

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }
    public function nurse()
    {
        return $this->belongsTo(Nurse::class);
    }
    
    public function messages()
    {
        return $this->hasMany(Message::class);
    } 
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}
