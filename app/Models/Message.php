<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    
    protected $fillable = ['nurse_id', 'patient_id', 'reminder_id', 'message', 'is_read'];

    public function nurse()
    {
        return $this->belongsTo(Nurse::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function reminder()
    {
        return $this->belongsTo(Reminder::class);
    }
}
