<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectDocumentationReview extends Model
{
    public const STATUS_PENDING = 'pending_review';
    public const STATUS_REVIEWED = 'reviewed';
    public const STATUS_NEEDS_IMPROVEMENT = 'needs_improvement';
    public const STATUS_NOT_PROVIDED = 'not_provided';

    public const VALID_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_REVIEWED,
        self::STATUS_NEEDS_IMPROVEMENT,
        self::STATUS_NOT_PROVIDED,
    ];

    public const CHECKLIST_STATES = [
        'verified',
        'needs_improvement',
        'not_provided',
        'not_applicable',
    ];

    protected $fillable = [
        'project_id',
        'admin_id',
        'checklist',
        'feedback',
        'review_status',
        'reviewed_at',
    ];

    protected $casts = [
        'checklist' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
