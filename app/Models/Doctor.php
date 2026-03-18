<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Doctor extends Authenticatable
{
    use HasFactory, Notifiable,HasApiTokens;


 

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = "doctors";
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'fcm_token'
    ];
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    } 
}
