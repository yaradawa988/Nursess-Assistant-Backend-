<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Nurse extends Authenticatable
{
    use HasFactory, Notifiable,HasApiTokens;

    

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = "nurses";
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
    public function messages()
    {
        return $this->hasMany(Message::class);
    } 

}
