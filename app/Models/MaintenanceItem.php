<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class MaintenanceItem extends Model
{
    use HasFactory;

    protected $fillable=['name'];

    public function maintenanceOrders(): BelongsToMany
    {
        return $this->belongsToMany(MaintenanceOrder::class);
    }
}
