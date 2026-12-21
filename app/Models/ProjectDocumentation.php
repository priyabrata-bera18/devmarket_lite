<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectDocumentation extends Model
{
    protected $fillable = [
        'project_id',
        'installation_guide',
        'technical_requirements',
        'user_guide',
        'setup_video_url',
        'known_issues',
    ];

    protected $casts = [
        'technical_requirements' => 'array',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
