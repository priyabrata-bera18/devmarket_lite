<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const STATUS_INITIATED = 'initiated';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_FAILED = 'failed';

    public const VALID_STATUSES = [
        self::STATUS_INITIATED,
        self::STATUS_VERIFIED,
        self::STATUS_FAILED,
    ];

    protected $fillable = [
        'order_id',
        'provider',
        'provider_order_id',
        'provider_payment_id',
        'amount',
        'currency',
        'status',
        'payload_meta',
        'verified_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payload_meta' => 'array',
        'verified_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
