<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Receipt extends Model
{
    use HasFactory;

//    protected  $fillable=['date', 'type_of_document', 'employee_name', 'amount', 'payment_type', 'transfer_date', 'notes', 'pay_now_or_later', 'user_id', 'contract_id'];

        protected  $fillable=['employee_name', 'communication_type', 'communication_date', 'payment_date', 'customer_response',
                          'paid', 'payment_type', 'payment_amount', 'notes', 'user_id', 'contract_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function debtCollections(): HasMany
    {
        return $this->hasMany(DebtCollection::class);
    }

}
