<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MaintenanceOrder extends Model
{
    use HasFactory;

    protected $fillable=['category', 'code', 'exit_counter', 'current_date', 'replay_date', 'notes',
                         'car_id', 'driver_id', 'workshop_branch_id', 'workshop_type_id'];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function workshopType(): BelongsTo
    {
        return $this->belongsTo(WorkshopType::class);
    }

    public function workshopBranch(): BelongsTo
    {
        return $this->belongsTo(WorkshopBranch::class);
    }

    public function maintenanceItems(): BelongsToMany
    {
        return $this->belongsToMany(MaintenanceItem::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(MaintenanceOrderDocument::class);
    }
}
