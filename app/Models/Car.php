<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Car extends Model
{
    use HasFactory;

    const STATUS_AVAILABLE = 1;
    const STATUS_RENTED = 2;
    const STATUS_MAINTENANCE_SERVICE = 3;
    const STATUS_ACCIDENT = 4;
    const STATUS_NOT_ACTIVE = 5;
    const STATUS_STOLEN = 6;

    protected $fillable=[
                            'plate_number', 'vehicle_chassis_number', 'car_serial_number', 'the_date_of_purchase',
                            'purchase_amount', 'color', 'manufacturing_year', 'counter_number', 'plate_type',
//                            'fuel_type', 'oil_type',
                            'insurance_photo', 'form_photo', 'rent_daily', 'rent_weekly', 'rent_monthly',
                            'minimum_rent', 'price_before_tax', 'price_after_tax', 'additional_price_per_kilometer',
                            'daily_limit_for_km', 'extra_hours', 'additional_hourly_rate', 'full_fuel_tank',
                            'insurance_company', 'policy_number', 'expiry_date', 'the_form_ends', 'endurance_fees',
                            'operating_card_number', 'release_date_of_operating_card', 'expiry_date_of_operating_card',
                            'operating_card_image', 'car_model_id', 'car_type_id', 'manufacturer_company_id', 'transmission_id',
                            'insurance_type_id','branch_id', 'status','investor_management_id'
    ];

    public function carType(): BelongsTo
    {
        return $this->belongsTo(CarType::class);
    }

    public function carModel(): BelongsTo
    {
        return $this->belongsTo(CarModel::class);
    }

    public function ManufacturerCompany(): BelongsTo
    {
        return $this->belongsTo(ManufacturerCompany::class);
    }

    public function transmission(): BelongsTo
    {
        return $this->belongsTo(Transmission::class);
    }

    public function insuranceType(): BelongsTo
    {
        return $this->belongsTo(InsuranceType::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ItemImage::class);
    }

    public function rents(): HasMany
    {
        return $this->hasMany(VehicleRent::class);
    }

    public function companyRents(): HasMany
    {
        return $this->hasMany(CompanyRent::class);
    }

    // new
    public function transponders(): HasMany
    {
        return $this->hasMany(TransponderCar::class);
    }

    // new 15/09/2024
    public function maintenanceOrders(): HasMany
    {
        return $this->hasMany(MaintenanceOrder::class);
    }

    // new 09/17/2024
    public function externalMaintenances(): HasMany
    {
        return $this->hasMany(ExternalMaintenance::class);
    }

    // new 09/25/2024

    public function investorManagement(): BelongsTo
    {
        return $this->belongsTo(InvestorManagement::class);
    }

    public function vehicleCheckRecord(): HasOne
    {
        return $this->hasOne(VehicleCheckRecords::class);
    }




    public  function  getMaterialAttribute($status)
    {
        switch ($this->status){
            case self::STATUS_AVAILABLE:
                return 'متوفر';
            case self::STATUS_RENTED:
                return 'مؤجر';
            case self::STATUS_MAINTENANCE_SERVICE:
                return 'خدمة صيانة' ;
            case self::STATUS_ACCIDENT:
                return 'حادث';
            case self::STATUS_NOT_ACTIVE:
                return 'غير فعالة';
            case self::STATUS_STOLEN:
                return 'مسروقة';
        }

        return 'متوفر';
    }

}




