<?php

namespace App\Exports;

use App\Models\Car;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsersExport implements FromCollection, WithHeadings , WithStyles , ShouldAutoSize
{
    public function headings(): array {

        return [
            "الفئة",
            "فئة الهوية",
            "نوع الهوية",
            "الخصم",
            "رقم الهوية",
            "نسخة الهوية",
            "تاريخ انتهاء الهوية",
            "تاريخ انتهاء الهوية - كتابة",
            "مكان الاصدار",
            "رقم الشهادة",
            "تاريخ انتهاء الشهادة",
            "تاريخ انتهاء رقم الرخصة - كتابة",
            "الموظف",
            "رقم الهاتف",
            "رقم هاتف المنزل",
            "رقم هاتف العمل",
            "البريد الالكتروني",
            "الجنسية",
            "مدينة الاقامة",
            "تاريخ الميلاد",
            "رقم البناء",
            "اسم الشارع",
            "الحي",
            "المدينة",
            "البلد",
            "الرمز البريدي",
            "العنوان الاضافي",
            "الاسم",
        ];

    }


    public function collection(){

        return User::query()->orderBy('created_at','desc')->get()->map(function($user) {
            return [
                'identity_id'       =>$user->identity->name,
                'identity_class_id' =>$user->identityClass->name,
                'identity_type_id'  =>$user->identityType->name,
                'discount_list_id'  =>$user->discountList->name,
                'identity_number'   =>$user->identity_number,
                'identity_copy'     => $user->identity_copy,
                'identity_expired_date' => $user->identity_expired_date,
                'identity_expired_date_writing' => $user->identity_expired_date_writing,
                'place_issue_ID'    => $user->place_issue_ID,
                'license_number'    => $user->license_number,
                'license_expired_date' => $user->license_expired_date,
                'license_expired_date_writing' => $user->license_expired_date_writing,
                'employer'          => $user->employer,
                'phone_number'      => $user->phone_number,
                'home_phone'        => $user->home_phone,
                'work_phone'        => $user->work_phone,
                'email'             => $user->email,
                'nationality'       => $user->nationality,
                'city_of_residence' => $user->city_of_residence,
                'birth_date'        => $user->birth_date,
                'building_number'   => $user->building_number,
                'street_name'       => $user->street_name,
                'neighborhood'      => $user->neighborhood,
                'city'              => $user->city,
                'country'           => $user->country,
                'postal_code'       => $user->postal_code,
                'additional_address'=> $user->additional_address,
                'name'              => $user->name,

            ];
        });


    }

    public function styles(Worksheet $sheet)
    {
        // Apply bold font to the header row
        $sheet->getStyle('A1:' . $sheet->getHighestColumn() . '1')->applyFromArray([
            'font' => [
                'bold' => true,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFFF00'], // Specify your desired background color here (e.g., yellow)
            ],
        ]);

        // Adjust text direction for the entire sheet
        $sheet->setRightToLeft(true);

        // Adjust alignment for individual columns
        $sheet->getStyle('A:B')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        // Add more columns as needed
    }

    public function columnWidths(): array
    {
        return [
            'A' => 55,
            'B' => 45,
        ];
    }


}
