<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $fillable = [
        'buyer_id',
        'project_id',
    ];

    public function buyer()
    {
        return $this->belongsTo(Registration::class, 'buyer_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
