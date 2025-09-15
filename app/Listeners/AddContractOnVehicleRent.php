<?php

namespace App\Listeners;

use App\Events\CreateContract;
use App\Models\Contract;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AddContractOnVehicleRent
{

    public function handle(CreateContract $event): void
    {
        $vehicleRent = $event->vehicleRent;

        Contract::query()->create([
            'vehicle_rent_id' => $vehicleRent->id,
            'agent_name' => $vehicleRent->user->name,
            'car_type' => $vehicleRent->car->carType->name,
            'car_serial_number' => $vehicleRent->car->car_serial_number,
            'plate_number' => $vehicleRent->car->plate_number,
            'start_rent_date' => $vehicleRent->start_rent_date,
            'expired_rent_date' => $vehicleRent->expired_rent_date,
            'notes' => $vehicleRent->notes,
            'amount_paid_for_now' => $vehicleRent->advanced_amount,
            'traffic_violations' => 0,
            'fines' => 0,
//            'employee_name' => $vehicleRent->id,
//            'communication_type' => $vehicleRent->id,
//            'communication_date' => $vehicleRent->id,
//            'payment_date' => $vehicleRent->id,
//            'customer_response' => $vehicleRent->id,
//            'paid' => $vehicleRent->id,
//            'payment_type' => $vehicleRent->id,
//            'payment_amount' => $vehicleRent->id,
            'status' => 'opened',
//            'closure_choice' => $vehicleRent->id,
//            'debt_notes' => $vehicleRent->id,
            ]);

    }
}
