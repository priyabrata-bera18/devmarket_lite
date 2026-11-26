<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Technology extends Model
{
    use HasFactory;

    protected $table = 'technologies';

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'category',
        'description',
        'status',
    ];

    /**
     * Scope for active technologies only.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Projects associated with this technology.
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_technology')
            ->withTimestamps();
    }

    /**
     * Approved projects associated with this technology.
     */
    public function approvedProjects()
    {
        return $this->belongsToMany(Project::class, 'project_technology')
            ->where('projects.status', 'approved')
            ->withTimestamps();
    }
}
