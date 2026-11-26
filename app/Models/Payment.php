<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Payment rows are written only by the payment service after server-side
 * verification with the provider. Nothing here is mass assignable.
 */
class Payment extends Model
{
    use HasFactory;

    protected $fillable = [];

    protected $attributes = [
        'status' => 'created',
        'currency' => 'INR',
    ];

    protected function casts(): array
    {
        return [
            'status' => PaymentStatus::class,
            'amount' => 'integer',
            'payload' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function formattedAmount(): string
    {
        return Money::format($this->amount, $this->currency);
    }
}
