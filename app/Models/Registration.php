<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Registration extends Authenticatable
{

    use Notifiable;

    protected $table = 'registrations';
    protected $fillable = [
        'role',
        'name',
        'email',
        'phone',
        'password',
        'image',
        'status',
        'country_code',
        'currency_code',
        'email_verified_at',
        'google_id',
    ];

    protected $hidden = [
        'password',
    ];
}
