<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'developer_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'currency',
        'thumbnail',
        'demo_url',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function developer()
    {
        return $this->belongsTo(Registration::class, 'developer_id');
    }
}
