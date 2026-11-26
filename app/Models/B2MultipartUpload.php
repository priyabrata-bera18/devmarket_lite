<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class B2MultipartUpload extends Model
{
    protected $table = 'b2_multipart_uploads';

    protected $fillable = [
        'developer_id',
        'project_id',
        'upload_id',
        'object_key',
        'client_filename',
        'file_size',
        'part_size',
        'total_parts',
        'status',
        'completed_at',
        'consumed_at',
        'expires_at',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'part_size' => 'integer',
        'total_parts' => 'integer',
        'completed_at' => 'datetime',
        'consumed_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function developer()
    {
        return $this->belongsTo(Registration::class, 'developer_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isConsumed(): bool
    {
        return !is_null($this->consumed_at);
    }
}
