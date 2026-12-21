<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeveloperPayoutAccount extends Model
{
    protected $fillable = [
        'developer_id',
        'provider',
        'provider_account_reference',
        'account_holder_name',
        'account_type',
        'masked_account_reference',
        'encrypted_account_reference',
        'ifsc_or_routing',
        'verification_status',
        'is_default',
    ];

    protected $hidden = [
        'encrypted_account_reference',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'encrypted_account_reference' => 'encrypted',
    ];

    public function developer()
    {
        return $this->belongsTo(Registration::class, 'developer_id');
    }

    public function withdrawalRequests()
    {
        return $this->hasMany(WithdrawalRequest::class, 'payout_account_id');
    }
}
