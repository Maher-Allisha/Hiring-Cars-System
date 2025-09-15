<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExternalMaintenanceDocument extends Model
{
    use HasFactory;

    protected $fillable=['external_maintenance_id', 'file_path', 'file_type',];

    public function externalMaintenance(): BelongsTo
    {
        return $this->belongsTo(ExternalMaintenance::class);
    }
}
