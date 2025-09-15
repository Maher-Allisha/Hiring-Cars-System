<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VehicleRent extends Model
{
    use HasFactory;
    protected $fillable = [
                            'user_id', 'driver_id', 'car_id',
                            'start_rent_date', 'expired_rent_date', 'rent_day_number',
                            'payment_mechanism', 'number_of_installments', 'instalment_amount',
                            'exit_time', 'advanced_amount', 'payment_type', 'optional_payment_way', 'notes',
                            'price_before_tax','price_after_tax',
//        'is_confirmed'
    ];



    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function accessories(): BelongsToMany
    {
        return $this->belongsToMany(Accessory::class ,'accessory_vehicle_rent','vehicle_rent_id','accessory_id');
    }

//    public function vehicleCheckRecords(): HasOne
//    {
//        return $this->HasOne(VehicleCheckRecords::class);
//    }

    public function contract(): HasOne
    {
        return $this->hasOne(Contract::class);
    }

    public function getTotalNotesAttribute(): int
    {
        $vehicleCheckRecords = $this->vehicleCheckRecords;

        $notesCount = 0;

        // Count non-null notes in the VehicleRent table
        if (!empty($this->notes)) {
            $notesCount++;
        }

        // Count non-null notes in the related VehicleCheckRecords table
        if ($vehicleCheckRecords) {
            if (!empty($vehicleCheckRecords->note_one)) {
                $notesCount++;
            }
            if (!empty($vehicleCheckRecords->note_two)) {
                $notesCount++;
            }
        }

        return $notesCount;
    }


}
