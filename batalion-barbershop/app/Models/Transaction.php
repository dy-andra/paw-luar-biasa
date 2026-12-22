<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'invoice_number',
        'created_by',
        'capster_id',
        'transaction_date',
        'status',
        'payment_method',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();   // createdBy()
    }

    public function capster(): BelongsTo
    {
        return $this->belongsTo(User::class, 'capster_id')->withTrashed();   // capster()
    }

    public function transactionServices(): HasMany
    {
        return $this->hasMany(TransactionService::class);
    }

    public function transactionProducts(): HasMany
    {
        return $this->hasMany(TransactionProduct::class);
    }
}
