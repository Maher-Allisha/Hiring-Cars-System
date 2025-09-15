<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerFollowUp extends Model
{
    use HasFactory;
    protected  $fillable=['employee_name', 'communication_type', 'communication_date', 'payment_date', 'customer_response',
        'paid', 'payment_type', 'payment_amount_for_violations_fines', 'payment_amount_added_last_payment', 'notes', 'user_id', 'contract_id'];

        public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }
}
