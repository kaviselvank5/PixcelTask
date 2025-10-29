<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // <-- Important
use Laravel\Sanctum\HasApiTokens; // <-- Add this // 
use Illuminate\Notifications\Notifiable;


class Register extends Authenticatable
{
    use HasApiTokens, Notifiable;




        use Notifiable;

    protected $table = 'registers'; 

        use HasApiTokens, HasFactory;

    protected $fillable=['name','email','password'];


     protected $hidden = [
        'password',
    ];
}
