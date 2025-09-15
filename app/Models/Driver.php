<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'identity_number', 'identity_copy', 'identity_expired_date', 'place_issueID', 'license_number',
        'license_expired_date', 'employer', 'home_phone', 'work_phone', 'nationality', 'city_of_residence',
        'birth_date', 'identity_photo', 'building_number',
        'street_name','neighborhood', 'city', 'country',
        'postal_code', 'additional_address', 'name', 'email', 'phone_number',
        'identity_id', 'identity_class_id', 'identity_type_id',
    ];

    public function identity(): BelongsTo
    {
        return $this->belongsTo(Identity::class);
    }

    public function identityClass(): BelongsTo
    {
        return $this->belongsTo(IdentityClass::class);
    }

    public function identityType(): BelongsTo
    {
        return $this->belongsTo(IdentityType::class);
    }

    public function rents(): HasMany
    {
        return $this->hasMany(VehicleRent::class);
    }

    public function companyRents(): HasMany
    {
        return $this->hasMany(CompanyRent::class);
    }

    public function transponders(): HasMany
    {
        return $this->hasMany(TransponderCar::class);
    }

    // new 15/09/2024
    public function maintenanceOrders(): HasMany
    {
        return $this->hasMany(MaintenanceOrder::class);
    }
}
