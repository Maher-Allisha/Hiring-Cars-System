<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenancePurchase extends Model
{
    use HasFactory;

    protected $fillable=['supplier_id', 'tax_number', 'supplier_phone', 'supplier_address', 'type_of_Purchase',];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function billingManagements(): BelongsToMany
    {
        return $this->belongsToMany(BillingManagement::class , 'pivot_purchase_billing');
    }
}
