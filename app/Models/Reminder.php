<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Patient;
class Reminder extends Model
{
    protected $fillable = [
        'patient_id',
        'medication_name',
        'reminder_time',
         'completed',
         'notified'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
 
   }
   public function messages()
    {
        return $this->hasMany(Message::class);
    } 
}

