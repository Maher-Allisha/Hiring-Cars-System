<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Offer extends Model
{
    use HasFactory;
    protected $fillable=['name', 'discount', 'start_offer_date', 'expire_offer_date',
                         'branch_id',];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function ManufacturerCompanies(): BelongsToMany
    {
        return $this->belongsToMany(ManufacturerCompany::class ,'manufacturer_company_offer','offer_id','manufacturer_company_id');
    }

    public function carModels(): BelongsToMany
    {
        return $this->belongsToMany(CarModel::class ,'car_model_offer','offer_id','car_model_id');
    }

}
