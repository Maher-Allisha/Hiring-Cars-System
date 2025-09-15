<?php

namespace App\Imports;

use App\Models\Car;
use App\Models\User;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;


class UserImport  implements ToModel, WithHeadingRow
{

    public function model(array $row)
    {
        return new User([
            'identity_id' => $row['identity_id'],
            'identity_class_id' => $row['identity_class_id'],
            'identity_type_id' => $row['identity_type_id'],
            'discount_list_id' => $row['discount_list_id'],
            'identity_number' => $row['identity_number'],
            'identity_copy' => $row['identity_copy'],
            'identity_expired_date' => $row['identity_expired_date'],
            'place_issue_ID' => $row['place_issue_ID'],
            'license_number' => $row['license_number'],
            'license_expired_date' => $row['license_expired_date'],
            'name' => $row['name'],
            'phone_number' => $row['phone_number'],
            'employer' => $row['employer'],
            'nationality' => $row['nationality'],
            'city_of_residence' => $row['city_of_residence'],
            'birth_date' => $row['birth_date'],
            'home_phone' => $row['home_phone'],
            'work_phone' => $row['work_phone'],
            'email' => $row['email'],
            'building_number' => $row['building_number'],
            'street_name' => $row['street_name'],
            'neighborhood' => $row['neighborhood'],
            'city' => $row['city'],
            'country' => $row['country'],
            'postal_code' => $row['postal_code'],
            'additional_address' => $row['additional_address'],
            'password' => $row['password'],
            '' => $row[''],
        ]);
    }

}
