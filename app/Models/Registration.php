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

    /**
     * All projects submitted by this user (if role is developer).
     */
    public function projects()
    {
        return $this->hasMany(Project::class, 'developer_id');
    }

    /**
     * Approved projects submitted by this developer.
     */
    public function approvedProjects()
    {
        return $this->hasMany(Project::class, 'developer_id')->where('status', 'approved');
    }
}
