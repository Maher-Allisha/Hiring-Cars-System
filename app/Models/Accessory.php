<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Accessory extends Model
{
    use HasFactory;

    protected $fillable=['name', 'english_name', 'description', 'price'];

    public function vehicleRents(): BelongsToMany
    {
        return $this->belongsToMany(VehicleRent::class ,'accessory_vehicle_rent','accessory_id','vehicle_rent_id');
    }

    public function companyRents(): BelongsToMany
    {
        return $this->belongsToMany(CompanyRent::class ,'accessory_company_rent','accessory_id','company_rent_id');
    }

}
