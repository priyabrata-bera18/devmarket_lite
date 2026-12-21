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

    protected $casts = [
        'email_verified_at' => 'datetime',
        'status' => 'boolean',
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

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'buyer_id');
    }

    public function wishlistedProjects()
    {
        return $this->belongsToMany(Project::class, 'wishlists', 'buyer_id', 'project_id')->withTimestamps();
    }

    /**
     * Orders placed by this user as a buyer.
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    /**
     * Download audit logs for this buyer.
     */
    public function projectDownloads()
    {
        return $this->hasMany(ProjectDownload::class, 'buyer_id');
    }

    public function reviews()
    {
        return $this->hasMany(ProjectReview::class, 'buyer_id');
    }
}
