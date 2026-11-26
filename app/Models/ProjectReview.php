<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectReview extends Model
{
    protected $fillable = [
        'project_id',
        'buyer_id',
        'order_id',
        'rating',
        'comment',
        'is_hidden',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_hidden' => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function buyer()
    {
        return $this->belongsTo(Registration::class, 'buyer_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function scopeVisible($query)
    {
        return $query->where('is_hidden', false);
    }
}
