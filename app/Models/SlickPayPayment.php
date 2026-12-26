<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class SlickPayPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'slickpay_invoice_id',
        'status',
        'currency',
        'amount',
        'payment_type',
        'payment_reference_id',
        'checkout_url',
        'payload',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payload' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function financialLedgers(): MorphOne
    {
        return $this->morphOne(FinancialLedger::class, 'source');
    }
}
