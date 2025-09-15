<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [ 'vehicle_rent_id', 'company_rent_id', 'agent_name', 'car_type', 'car_serial_number', 'plate_number',
                            'start_rent_date', 'expired_rent_date', 'notes',
                            'employee_name', 'communication_type', 'communication_date', 'payment_date', 'customer_response',
                            'paid', 'payment_type', 'payment_amount', 'status', 'closure_choice', 'debt_notes',
        // added for contact report
                            'amount_paid_for_now',
                            'traffic_violations',
                            'fines'];

    public function vehicleRent(): BelongsTo
    {
        return $this->belongsTo(VehicleRent::class);
    }

    public function companyRent(): BelongsTo
    {
        return $this->belongsTo(CompanyRent::class);
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class);
    }

    public function customerFollowUps(): HasMany
    {
        return $this->hasMany(CustomerFollowUp::class);
    }

}
