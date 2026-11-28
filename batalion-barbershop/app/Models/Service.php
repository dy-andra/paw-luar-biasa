<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'service_name',
        'description',
        'price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function serviceCommission(): HasOne
    {
        return $this->hasOne(ServiceCommission::class);
    }

    public function transactionServices(): HasMany
    {
        return $this->hasMany(TransactionService::class);
    }
}
