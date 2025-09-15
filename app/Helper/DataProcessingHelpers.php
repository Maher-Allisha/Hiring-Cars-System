<?php

use App\Models\Car;
use App\Models\VehicleCheckRecords;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;


// STRING HELPERS

function getAction(): ?string
{
    return explode("@", Route::currentRouteAction())[1] ?? "";
}

function newStd($array = []): stdClass
{
    $std = new \stdClass();
    foreach ($array as $key => $value) {
        $std->$key = $value;
    }
    return $std;
}

function getMaterialStatus(): array
{
    $available = newStd(
        ['name' => 'متوفر', 'id' => Car::STATUS_AVAILABLE]
    );
    $rented= newStd(
        ['name' => 'مؤجر', 'id' => Car::STATUS_RENTED]
    );
    $maintenance= newStd(
        ['name' => 'خدمة صيانة', 'id' => Car::STATUS_MAINTENANCE_SERVICE]
    );
    $accident= newStd(
        ['name' => 'حادث', 'id' => Car::STATUS_ACCIDENT]
    );
    $not_effective= newStd(
        ['name' => 'غير فعالة', 'id' => Car::STATUS_NOT_ACTIVE]
    );
    $stolen= newStd(
        ['name' => 'مسروقة', 'id' => Car::STATUS_STOLEN]
    );

    return [$available, $rented, $maintenance, $accident, $not_effective, $stolen];
}

//function getTechnicalStatusOfCar(): array
//{
//    $minor_scratch = newStd(
//        ['name' => 'خدش بسيط', 'id' => VehicleCheckRecords::minor_scratch]
//    );
//    $deep_scratch = newStd(
//        ['name' => 'خدش عميق', 'id' => VehicleCheckRecords::deep_scratch]
//    );
//    $very_deep_scratch= newStd(
//        ['name' => 'خدش عميق جدا', 'id' => VehicleCheckRecords::very_deep_scratch]
//    );
//    $bend_structure= newStd(
//        ['name' => 'انحناء في الهيكل', 'id' => VehicleCheckRecords::bend_structure]
//    );
//
//    return [$minor_scratch, $deep_scratch, $very_deep_scratch, $bend_structure];
//}


