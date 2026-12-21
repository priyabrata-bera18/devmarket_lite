<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeveloperEarning extends Model
{
    protected $fillable = [
        'developer_id',
        'order_id',
        'order_item_id',
        'entry_type',
        'gross_amount',
        'commission_rate',
        'commission_amount',
        'net_amount',
        'currency',
        'reference',
    ];

    protected $casts = [
        'gross_amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    public function developer()
    {
        return $this->belongsTo(Registration::class, 'developer_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }
}
