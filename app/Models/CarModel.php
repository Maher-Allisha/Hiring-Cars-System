<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarModel extends Model
{
    use HasFactory;
    protected $fillable=['name'];

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }

    public function offers(): BelongsToMany
    {
        return $this->belongsToMany(Offer::class ,'car_model_offer','car_model_id','offer_id');
    }
}
