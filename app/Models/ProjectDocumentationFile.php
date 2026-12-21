<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectDocumentationFile extends Model
{
    public const TYPE_README = 'readme';
    public const TYPE_PDF = 'pdf';
    public const TYPE_SCREENSHOT = 'screenshot';

    protected $fillable = [
        'project_id',
        'file_type',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
