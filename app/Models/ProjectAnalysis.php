<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectAnalysis extends Model
{
    protected $table = 'project_analyses';

    protected $fillable = [
        'project_id',
        'status',
        'detected_technologies',
        'error_message',
        'scanned_at',
    ];

    protected $casts = [
        'detected_technologies' => 'array',
        'scanned_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
