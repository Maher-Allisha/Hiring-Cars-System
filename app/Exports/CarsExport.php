<?php

namespace App\Exports;

use App\Models\Car;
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

class CarsExport implements FromCollection, WithHeadings , WithStyles , ShouldAutoSize
{
    public function headings(): array {

        return [
            "موديل السيارة",
            "نوع السيارة",
            "الشركة المصنعة",
            "ناقل الحركة",
            "نوع التأمين",
            "رقم اللوحة",
            "رقم الهيكل",
            "الرقم التسلسلي",
            "تاريخ الشراء",
            "مبلغ الشراء",
            "اللون",
            "سنة الصنع",
            "رقم العداد",
            "الفرع",
            "نوع اللوحة",
            "نوع الوقود",
            "نوع الزيت",
            "رمز المالك",
            "سعر الايجار اليومي",
            "سعر الايجار الاسبوعي",
            "سعر الايجار الشهري",
            "الحد الأدنى للإيجار",
            "سعر قبل الضريبة",
            "سعر بعد الضريبة",
            "سعر الكيلو متر الاضافي",
            "الحد اليومي للكيلو متر",
            "الساعات الاضافية",
            "سعر الساعة الاضافية",
            "قيمة خزان الوقود الممتلئ",
            "شركة التأمين",
            "رقم البوليصة",
            "تاريخ الانتهاء",
            " تاريخ انتهاء الاستمارة و الفحص الدوري",
            "رسوم التحمل",
            "رقم كرت التشغيل",
            "تاريخ اصدار كرت التشغيل",
            "تاريخ انتهاء كرت التشغيل",
            "حالة السيارة",
        ];

    }


    public function collection(){

        return Car::query()->orderBy('created_at','desc')->get()->map(function($car) {
            return [
                'car_model_id' =>$car->carType->name,
                'car_type_id' =>$car->carModel->name,
                'manufacturer_company_id' =>$car->ManufacturerCompany->name,
                'transmission_id' =>$car->transmission->name,
                'insurance_type_id' =>$car->insuranceType->name,
                'investor_management_id' =>$car->investorManagement->name,
                'plate_number'    => $car->plate_number,
                'vehicle_chassis_number'    => $car->vehicle_chassis_number,
                'car_serial_number'    => $car->car_serial_number,
                'the_date_of_purchase'    => $car->the_date_of_purchase,
                'purchase_amount'    => $car->purchase_amount,
                'color'    => $car->color,
                'manufacturing_year'    => $car->manufacturing_year,
                'counter_number'    => $car->counter_number,
                'branch_id'    => $car->branch->name,
                'plate_type'    => $car->plate_type,
                'fuel_type'    => $car->fuel_type,
                'oil_type'    => $car->oil_type,
                'rent_daily'    => $car->rent_daily,
                'rent_weekly'    => $car->rent_weekly,
                'rent_monthly'    => $car->rent_monthly,
                'minimum_rent'    => $car->minimum_rent,
                'price_before_tax'    => $car->price_before_tax,
                'price_after_tax'    => $car->price_after_tax,
                'additional_price_per_kilometer'    => $car->additional_price_per_kilometer,
                'daily_limit_for_km'    => $car->daily_limit_for_km,
                'extra_hours'    => $car->extra_hours,
                'additional_hourly_rate'    => $car->additional_hourly_rate,
                'full_fuel_tank'    => $car->full_fuel_tank,
                'insurance_company'    => $car->insurance_company,
                'policy_number'    => $car->policy_number,
                'expiry_date'    => $car->expiry_date,
                'the_form_ends'    => $car->the_form_ends,
                'endurance_fees'    => $car->endurance_fees,
                'operating_card_number'    => $car->operating_card_number,
                'release_date_of_operating_card'    => $car->release_date_of_operating_card,
                'expiry_date_of_operating_card'    => $car->expiry_date_of_operating_card,
                'status'    => $car->getMaterialAttribute($car->status),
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
