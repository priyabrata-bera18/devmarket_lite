<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'project_id',
        'developer_id',
        'project_title_snapshot',
        'unit_price',
        'currency',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function developer()
    {
        return $this->belongsTo(Registration::class, 'developer_id');
    }

    public function downloads()
    {
        return $this->hasMany(ProjectDownload::class);
    }
}
