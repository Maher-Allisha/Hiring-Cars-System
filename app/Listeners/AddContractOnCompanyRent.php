<?php

namespace App\Listeners;

use App\Events\CreateCompanyContract;
use App\Models\Contract;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class AddContractOnCompanyRent
{
    public function handle(CreateCompanyContract $event): void
    {
        $companyRent = $event->companyRent;

        Contract::query()->create([
            'company_rent_id' => $companyRent->id,
            'agent_name' => $companyRent->user->name,
            'car_type' => $companyRent->car->carType->name,
            'car_serial_number' => $companyRent->car->car_serial_number,
            'plate_number' => $companyRent->car->plate_number,
            'start_rent_date' => $companyRent->start_rent_date,
            'expired_rent_date' => $companyRent->expired_rent_date,
            'notes' => $companyRent->notes,
            'amount_paid_for_now' => $companyRent->advanced_amount,
            'traffic_violations' => 0,
            'fines' => 0,
//            'employee_name' => $companyRent->id,
//            'communication_type' => $companyRent->id,
//            'communication_date' => $companyRent->id,
//            'payment_date' => $companyRent->id,
//            'customer_response' => $companyRent->id,
//            'paid' => $companyRent->id,
//            'payment_type' => $companyRent->id,
//            'payment_amount' => $companyRent->id,
            'status' => 'opened',
//            'closure_choice' => $companyRent->id,
//            'debt_notes' => $companyRent->id,
        ]);

    }
}
