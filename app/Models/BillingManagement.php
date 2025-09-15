<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BillingManagement extends Model
{
    use HasFactory;
    protected $table='billing_managements';

    protected $fillable=['invoice_number', 'invoice_date', 'amount_before_tax', 'tax_percentage',
                         'total_after_tax', 'supplier_tax_number', 'purchase_quantity', 'supplier_id'];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function maintenancePurchases(): BelongsToMany
    {
        return $this->belongsToMany(MaintenancePurchase::class ,'pivot_purchase_billing');
    }


}
