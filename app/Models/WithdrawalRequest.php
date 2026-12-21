<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WithdrawalRequest extends Model
{
    protected $fillable = [
        'withdrawal_number',
        'developer_id',
        'amount',
        'currency',
        'status',
        'payout_account_id',
        'admin_id',
        'admin_note',
        'rejection_reason',
        'available_balance_snapshot',
        'requested_at',
        'reviewed_at',
        'processed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'available_balance_snapshot' => 'decimal:2',
        'requested_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public function developer()
    {
        return $this->belongsTo(Registration::class, 'developer_id');
    }

    public function payoutAccount()
    {
        return $this->belongsTo(DeveloperPayoutAccount::class, 'payout_account_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function payoutTransactions()
    {
        return $this->hasMany(PayoutTransaction::class, 'withdrawal_request_id');
    }

    public function latestTransaction()
    {
        return $this->hasOne(PayoutTransaction::class, 'withdrawal_request_id')->latestOfMany();
    }
}
