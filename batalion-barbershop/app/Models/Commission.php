<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commission extends Model
{
    protected $fillable = [
        'transaction_service_id',
        'capster_id',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function transactionService(): BelongsTo
    {
        return $this->belongsTo(TransactionService::class);
    }

    public function capster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'capster_id')->withTrashed();
    }
}
