<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExternalMaintenance extends Model
{
    use HasFactory;

    protected $fillable=['car_id'];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function externalMaintenanceDocuments(): HasMany
    {
        return $this->hasMany(ExternalMaintenanceDocument::class);
    }
}
