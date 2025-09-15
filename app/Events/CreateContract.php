<?php

namespace App\Events;

use App\Models\VehicleRent;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CreateContract
{
    use Dispatchable, SerializesModels;

    public $vehicleRent;

    public function __construct(VehicleRent $vehicleRent)
    {
        $this->vehicleRent = $vehicleRent;
    }
}
