<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectDownload extends Model
{
    protected $fillable = [
        'order_id',
        'order_item_id',
        'buyer_id',
        'project_id',
        'ip_address',
        'user_agent',
        'downloaded_at',
    ];

    protected $casts = [
        'downloaded_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function buyer()
    {
        return $this->belongsTo(Registration::class, 'buyer_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
