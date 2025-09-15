<?php

namespace App\Http\Controllers\Admin\Car;

use App\Helper\ImageHelper;
use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\CarRequest;
use App\Http\Requests\CarUpdateRequest;
use App\Imports\CarImport;
use App\Models\Branch;
use App\Models\Car;
use App\Exports\CarsExport ;
use App\Models\CarModel;
use App\Models\CarType;
use App\Models\InsuranceType;
use App\Models\InvestorManagement;
use App\Models\ItemImage;
use App\Models\ManufacturerCompany;
use App\Models\TechnicalStatus;
use App\Models\Transmission;
use App\Models\VehicleCheckRecordImage;
use App\Models\VehicleCheckRecords;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CarController extends Controller
{
    public $search = 'car';
    public $resource = ('car.car');
    public $route = 'cars';
    public $import = 'import';
    public $permission = 'add_vehicle';


    public function __construct()
    {
        view()->share('item', $this->resource);
        view()->share('route', $this->route);
        view()->share('search', $this->search);
        view()->share('import', $this->import);
        view()->share('permission', $this->permission);

    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.car._table',compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $carModels = CarModel::all();
        $carTypes  = CarType::all();
        $insuranceTypes = InsuranceType::all();
        $transmissions = Transmission::all();
        $manufacturers = ManufacturerCompany::all();
        $branches = Branch::all();
        $investorManagements = InvestorManagement::all();

        $technicalStatuses = TechnicalStatus::all();
        return view('admin.crud.car._create',
                            compact('carModels','carTypes','insuranceTypes',
                                             'transmissions','manufacturers','branches',
                                             'investorManagements','technicalStatuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CarRequest $request)
    {


        $input = $request->except(
            'plate_number', 'vehicle_chassis_number', 'car_serial_number', 'the_date_of_purchase',
            'purchase_amount', 'color', 'manufacturing_year', 'counter_number', 'plate_type',
//                            'fuel_type', 'oil_type',
            'insurance_photo', 'form_photo', 'rent_daily', 'rent_weekly', 'rent_monthly',
            'minimum_rent', 'price_before_tax', 'price_after_tax', 'additional_price_per_kilometer',
            'daily_limit_for_km', 'extra_hours', 'additional_hourly_rate', 'full_fuel_tank',
            'insurance_company', 'policy_number', 'expiry_date', 'the_form_ends', 'endurance_fees',
            'operating_card_number', 'release_date_of_operating_card', 'expiry_date_of_operating_card',
            'operating_card_image', 'car_model_id', 'car_type_id', 'manufacturer_company_id', 'transmission_id',
            'insurance_type_id','branch_id', 'status','investor_management_id'
        );

        $car_input = $request->only(
            'plate_number', 'vehicle_chassis_number', 'car_serial_number', 'the_date_of_purchase',
            'purchase_amount', 'color', 'manufacturing_year', 'counter_number', 'plate_type',
//                            'fuel_type', 'oil_type',
            'insurance_photo', 'form_photo', 'rent_daily', 'rent_weekly', 'rent_monthly',
            'minimum_rent', 'price_before_tax', 'price_after_tax', 'additional_price_per_kilometer',
            'daily_limit_for_km', 'extra_hours', 'additional_hourly_rate', 'full_fuel_tank',
            'insurance_company', 'policy_number', 'expiry_date', 'the_form_ends', 'endurance_fees',
            'operating_card_number', 'release_date_of_operating_card', 'expiry_date_of_operating_card',
            'operating_card_image', 'car_model_id', 'car_type_id', 'manufacturer_company_id', 'transmission_id',
            'insurance_type_id','branch_id', 'status','investor_management_id'
        );

        if($request->hasFile('car_photo') || $request->hasFile('insurance_photo') || $request->hasFile('form_photo') || $request->hasFile('operating_card_image') ) {

            $pathInsurancePhoto = ImageHelper::add($request->insurance_photo, null, 'insurance_photo');
            $pathFormPhoto = ImageHelper::add($request->form_photo, null, 'form_photo');
            $pathOperatingCardImage = ImageHelper::add($request->operating_card_image, null, 'operating_card_image');
            $car_input['insurance_photo'] = $pathInsurancePhoto;
            $car_input['form_photo'] = $pathFormPhoto;
            $car_input['operating_card_image'] = $pathOperatingCardImage;
            $car = Car::query()->create($car_input);

            if ($request->hasFile('car_photo')) {
                foreach ($request->file('car_photo') as $car_photo) {
                    $path = ImageHelper::add($car_photo, null, 'car_image');
                    $car->images()->create(['image_path' => $path]);
                }
            }
        }

        $vehicleCheckRecords = VehicleCheckRecords::query()->create($input);
        $vehicleCheckRecords['car_id'] = $car->id;
        $vehicleCheckRecords->save();

        if ($request->hasFile('photos')) {

            foreach ($request->file('photos') as $photo) {

                $path = ImageHelper::add($photo, null, 'vehicle_check_images');

                VehicleCheckRecordImage::query()->create([
                    'path' => $path,
                    'vehicle_check_record_id' => $vehicleCheckRecords->id,
                ]);
            }
        }
        return redirect()->route('dashboard.cars.index')->with('success', 'تم إضافة مركبة بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $car = Car::find($id);
        if (!$car) {
            return redirect()->back()->with('success', 'السيارة التي تحاول الوصول لها غير موجودة');
        }
        $carImages = $car->images;

        $VehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $id)->first();
        $images = VehicleCheckRecordImage::query()->where('vehicle_check_record_id',$VehicleCheckRecords->id)->get();
        return view('admin.crud.car._show', compact('car', 'carImages','VehicleCheckRecords','images'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $carModels = CarModel::all();
        $carTypes  = CarType::all();
        $insuranceTypes = InsuranceType::all();
        $transmissions = Transmission::all();
        $manufacturers = ManufacturerCompany::all();
        $branches = Branch::all();
        $investorManagements = InvestorManagement::all();


        $car = Car::query()->find($id);
        $selected_carModels = $car->car_model_id ;
        $selected_carTypes  = $car->car_type_id ;
        $selected_insuranceTypes = $car->insurance_type_id ;
        $selected_transmissions = $car->transmission_id ;
        $selected_manufacturers = $car->manufacturer_company_id ;
        $selected_branches = $car->branch_id ;
        $selected_investorManagements = $car->investor_management_id ;
        $carImages = $car->images;

        // new
        $VehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $id)->first(); // just example for now
        $technicalStatuses = TechnicalStatus::all();
        $selectedTechnicalStatuses = $VehicleCheckRecords->id;

        $images = VehicleCheckRecordImage::query()->where('vehicle_check_record_id',$VehicleCheckRecords->id)->get();

        return view('admin.crud.car._edit',
                            compact('car','carModels', 'carTypes', 'branches',
                                            'insuranceTypes', 'transmissions', 'manufacturers', 'carImages',
                                            'selected_carModels', 'selected_carTypes', 'selected_insuranceTypes', 'selected_transmissions',
                                            'selected_manufacturers', 'selected_branches','investorManagements','selected_investorManagements',
                                            'VehicleCheckRecords','technicalStatuses','selectedTechnicalStatuses','images'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CarUpdateRequest $request, string $id)
    {

        $input = $request->except(
            'plate_number', 'vehicle_chassis_number', 'car_serial_number', 'the_date_of_purchase',
            'purchase_amount', 'color', 'manufacturing_year', 'counter_number', 'plate_type',
//                            'fuel_type', 'oil_type',
            'insurance_photo', 'form_photo', 'rent_daily', 'rent_weekly', 'rent_monthly',
            'minimum_rent', 'price_before_tax', 'price_after_tax', 'additional_price_per_kilometer',
            'daily_limit_for_km', 'extra_hours', 'additional_hourly_rate', 'full_fuel_tank',
            'insurance_company', 'policy_number', 'expiry_date', 'the_form_ends', 'endurance_fees',
            'operating_card_number', 'release_date_of_operating_card', 'expiry_date_of_operating_card',
            'operating_card_image', 'car_model_id', 'car_type_id', 'manufacturer_company_id', 'transmission_id',
            'insurance_type_id','branch_id', 'status','investor_management_id'
        );

        $car_input = $request->only(
            'plate_number', 'vehicle_chassis_number', 'car_serial_number', 'the_date_of_purchase',
            'purchase_amount', 'color', 'manufacturing_year', 'counter_number', 'plate_type',
//                            'fuel_type', 'oil_type',
            'insurance_photo', 'form_photo', 'rent_daily', 'rent_weekly', 'rent_monthly',
            'minimum_rent', 'price_before_tax', 'price_after_tax', 'additional_price_per_kilometer',
            'daily_limit_for_km', 'extra_hours', 'additional_hourly_rate', 'full_fuel_tank',
            'insurance_company', 'policy_number', 'expiry_date', 'the_form_ends', 'endurance_fees',
            'operating_card_number', 'release_date_of_operating_card', 'expiry_date_of_operating_card',
            'operating_card_image', 'car_model_id', 'car_type_id', 'manufacturer_company_id', 'transmission_id',
            'insurance_type_id','branch_id', 'status','investor_management_id'
        );

        $car = Car::query()->find($id);
//        $car_input = $request->all();
            if ($request->hasFile('car_photo')) {
                foreach ($request->file('car_photo') as $car_photo) {
                    $path = ImageHelper::add($car_photo, null, 'car_image');
                    $car->images()->create(['image_path' => $path]);
                }
            }

            $pathInsurancePhoto = $request->hasFile('insurance_photo') ? ImageHelper::add($request->insurance_photo, null, 'insurance_photo') : $car->insurance_photo ;
            $pathFormPhoto = $request->hasFile('form_photo') ? ImageHelper::add($request->form_photo, null, 'form_photo') : $car->form_photo ;
            $pathOperatingCardImage = $request->hasFile('operating_card_image') ? ImageHelper::add($request->operating_card_image, null, 'operating_card_image') : $car->operating_card_image;

            $car_input['insurance_photo']=$pathInsurancePhoto;
            $car_input['form_photo']=$pathFormPhoto;
            $car_input['operating_card_image']=$pathOperatingCardImage;
            $car->update($car_input);

        $vehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $id)->first();
        $vehicleCheckRecords->update($input);

        if ($request->hasFile('photos')) {

            foreach ($request->file('photos') as $photo) {

                $path = ImageHelper::add($photo, null, 'vehicle_check_images');

                VehicleCheckRecordImage::query()->create([
                    'path' => $path,
                    'vehicle_check_record_id' => $vehicleCheckRecords->id,
                ]);
            }
        }

        return redirect()->route('dashboard.cars.index')->with('success', 'تم تعديل مركبة بنجاح');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $car = Car::query()->find($id);
        $vehicleCheckRecords = VehicleCheckRecords::query()->where('car_id',$car->id)->first();
        $images = VehicleCheckRecordImage::query()->where('vehicle_check_record_id',$vehicleCheckRecords->id)->get();

        foreach ($images as $image)
        {
            $image->delete();
        }
        $vehicleCheckRecords->delete();
        $car->delete();
        return redirect()->route('dashboard.cars.index')->with('success', 'تم حذف مركبة بنجاح');
    }
    public function deleteImage(Request $request)
    {
        $imageId = $request->input('image_id');
        $image = ItemImage::query()->find($imageId);
        if(!$image) {
            return response()->json(['error' => 'Image not found'], 404);
        }
        ImageHelper::delete($image);
        $image->delete();
        return response()->json(['success' => 'Image deleted successfully']);
    }

    public function search(Request $request)
    {
            $query = Car::query();
            if ($request->has('search')) {
                $searchTerm = $request->input('search');
                SearchHelper::search($query, $searchTerm);
            }
            $cars = $query->orderBy('created_at', 'desc')->paginate('10');
            return view('admin.crud.car._table', compact('cars'));
    }

    public function export()
    {
//        return Excel::download(new CarsExport, 'cars.xlsx');
        $file = Excel::raw(new CarsExport(), \Maatwebsite\Excel\Excel::XLSX);
        return response($file, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="cars.xlsx"',
        ])->withCookie(cookie('example', 'value', 60));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls',
        ]);

        try {
            Excel::import(new CarImport, $request->file('file'));

            return redirect()->route('dashboard.cars.index')->with('success', 'تم استيراد ملف الإكسل بنجاح');
        } catch (\Exception $e) {
            return back()->with('error', 'خطأ في الاستيراد قد حدث' . $e->getMessage());
        }
    }

//    public function details(Request $request)
//    {
//        // Validate that the car_id is provided and exists
//        $validated = $request->validate([
//            'car_id' => 'required|exists:cars,id',
//        ]);
//
//        // Eager load vehicleCheckRecord and its images
//        $car = Car::with('vehicleCheckRecord.vehicleCheckRecordImages')->find($validated['car_id']);
//
//        // Return a CarResource which includes the nested vehicle check record and images
//        return new \App\Http\Resources\CarResource($car);
//    }


    public function details(Request $request)
    {
        $carId = $request->input('car_id');
        $car = Car::query()->with('vehicleCheckRecord')->find($carId);

        if (!$car) {
            return response()->json(['error' => 'Car not found'], 404);
        }

        // Directly use the relationship (hasOne) without extra filtering
//        $vehicleCheckRecord = $car->vehicleCheckRecord;

        $vehicleCheckRecord = $car->vehicleCheckRecord->where('car_id',$carId)->first();

        // Debugging to check if images exist
//        $images =  $vehicleCheckRecord->vehicleCheckRecordImages->where('vehicle_check_record_id',$vehicleCheckRecord->id)->get();
        $images = $vehicleCheckRecord ? $vehicleCheckRecord->vehicleCheckRecordImages : collect([]);


        // Check if there are any images
        $imageUrls = [];
//        if ($images->isNotEmpty()) {

            foreach ($images as $image) {
                // Prepend the storage path
//                $imageUrls[] = asset($image->path);
                $imageUrls[] = [
                    'id'  => $image->id,
                    'url' => asset($image->path)
                    ];
            }
//        }
//        else {
//            $imageUrls[] = 'No images available';
//        }



        return response()->json([
            'car' => [
                'id' => $car->id,
                'rent_daily' => $car->rent_daily,
                'rent_weekly' => $car->rent_weekly,
                'rent_monthly' => $car->rent_monthly,
                'additional_hourly_rate' => $car->additional_hourly_rate,
                'additional_price_per_kilometer' => $car->additional_price_per_kilometer,
                'daily_limit_for_km' => $car->daily_limit_for_km,
                'extra_hours' => $car->extra_hours,
                'minimum_rent' => $car->minimum_rent,
            ],
            'vehicleCheckRecord' => $vehicleCheckRecord ?
                [
                'fuel_type' => $vehicleCheckRecord->fuel_type,
                'oil_type' => $vehicleCheckRecord->oil_type,
                'meter_reading' => $vehicleCheckRecord->meter_reading,
                'reflective_triangle_availability' => $vehicleCheckRecord->reflective_triangle_availability,
                'fire_extinguisher_availability' => $vehicleCheckRecord->fire_extinguisher_availability,
                'interior_screen_status' => $vehicleCheckRecord->interior_screen_status,
                'interior_upholstery_status' => $vehicleCheckRecord->interior_upholstery_status,
                'tire_status' => $vehicleCheckRecord->tire_status,
                'first_aid_kit_status' => $vehicleCheckRecord->first_aid_kit_status,
                'amount_of_fuel_available' => $vehicleCheckRecord->amount_of_fuel_available,
                'recall_date' => $vehicleCheckRecord->recall_date,
                'oil_change_date' => $vehicleCheckRecord->oil_change_date,
                'air_status' => $vehicleCheckRecord->air_status,
                'radio_recorder_status' => $vehicleCheckRecord->radio_recorder_status,
                'speedometer_status' => $vehicleCheckRecord->speedometer_status,
                'cover_equipment' => $vehicleCheckRecord->cover_equipment,
                'spare_wheel_status' => $vehicleCheckRecord->spare_wheel_status,
                'key_status' => $vehicleCheckRecord->key_status,
                'exit_counter' => $vehicleCheckRecord->exit_counter,
                'note_one' => $vehicleCheckRecord->note_one,
                'note_two' => $vehicleCheckRecord->note_two,
                'technical_status_id' => $vehicleCheckRecord->technical_status_id,
            ] : null,
            'images' => $images ? $imageUrls : null
        ]);
    }


//    public function details(Request $request)
//    {
//        $carId = $request->input('car_id');
//
//        $car = Car::with('vehicleCheckRecords')->find($carId);
//
//        if (!$car) {
//            return response()->json(['error' => 'Car not found'], 404);
//        }
//        $vehicleCheckRecord = $car->vehicleCheckRecords->sortByDesc('created_at')->first();
//
//
//        return response()->json([
//            'car' => [
//                'id' => $car->id,
//                'rent_daily' => $car->rent_daily,
//                'rent_weekly' => $car->rent_weekly,
//                'rent_monthly' => $car->rent_monthly,
//                'additional_hourly_rate' => $car->additional_hourly_rate,
//                'additional_price_per_kilometer' => $car->additional_price_per_kilometer,
//                'daily_limit_for_km' => $car->daily_limit_for_km,
//                'extra_hours' => $car->extra_hours,
//                'minimum_rent' => $car->minimum_rent,
//            ],
//            'vehicleCheckRecord' => $vehicleCheckRecord ? [
//                'fuel_type' => $vehicleCheckRecord->fuel_type,
//                'oil_type' => $vehicleCheckRecord->oil_type,
//                'meter_reading' => $vehicleCheckRecord->meter_reading,
//                'reflective_triangle_availability' => $vehicleCheckRecord->reflective_triangle_availability,
//                'fire_extinguisher_availability' => $vehicleCheckRecord->fire_extinguisher_availability,
//                'interior_screen_status' => $vehicleCheckRecord->interior_screen_status,
//                'interior_upholstery_status' => $vehicleCheckRecord->interior_upholstery_status,
//                'tire_status' => $vehicleCheckRecord->tire_status,
//                'first_aid_kit_status' => $vehicleCheckRecord->first_aid_kit_status,
//                'amount_of_fuel_available' => $vehicleCheckRecord->amount_of_fuel_available,
//                'recall_date' => $vehicleCheckRecord->recall_date,
//                'oil_change_date' => $vehicleCheckRecord->oil_change_date,
//                'air_status' => $vehicleCheckRecord->air_status,
//                'radio_recorder_status' => $vehicleCheckRecord->radio_recorder_status,
//                'speedometer_status' => $vehicleCheckRecord->speedometer_status,
//                'cover_equipment' => $vehicleCheckRecord->cover_equipment,
//                'spare_wheel_status' => $vehicleCheckRecord->spare_wheel_status,
//                'key_status' => $vehicleCheckRecord->key_status,
//                'exit_counter' => $vehicleCheckRecord->exit_counter,
//                'note_one' => $vehicleCheckRecord->note_one,
//                'note_two' => $vehicleCheckRecord->note_two,
//                'technical_status_id' => $vehicleCheckRecord->technical_status_id,
//
//            ] : null
//        ]);
//    }

    public function filter( $status)
    {
        $cars = [];
        switch ($status) {
            case 'available':
                $cars = Car::query()->where('status', '=', '1')
                                    ->whereDoesntHave('rents')
                                    ->paginate(5);
                break;
            case 'rented':
                $cars = Car::query()->where('status', '=', '2')->paginate(5);
                break;
            case 'maintenance':
                $cars = Car::query()->where('status', '=', '3')->paginate(5);
                break;
            case 'accident':
                $cars = Car::query()->where('status', '=', '4')->paginate(5);
                break;
            case 'not_active':
                $cars = Car::query()->where('status', '=', '5')->paginate(5);
                break;
            case 'stolen':
                $cars = Car::query()->where('status', '=', '6')->paginate(5);
                break;
            // Add more cases as needed
            default:
                abort(404);
        }

        return view('admin.crud.car._table', compact('cars'));
    }

    // car table filter
    public function CarTableFilter(Request $request)
    {
        $status = $request->input('status');

        $query = Car::query();

        if ($status) {
            switch ($status) {
                case Car::STATUS_AVAILABLE:
                    $cars = $query->where('status', '=', Car::STATUS_AVAILABLE)
                                  ->whereDoesntHave('rents')
                                  ->orderBy('created_at', 'desc')
                                  ->paginate(10);
                    return view('admin.crud.car._table', compact('cars'));

                case Car::STATUS_RENTED:
                    $suspendedCars = $query->where('status','=',Car::STATUS_RENTED)
                                           ->whereHas('rents.contract', function ($query) {
                                     $query->where('status', 'suspension'); })
                                           ->orderBy('created_at', 'desc')
                                           ->paginate(10);
                    return view('admin.crud.car.filters._table',compact('suspendedCars'));
                default:
                    // If no status matches, you can decide what to do
                    // For now, no additional filtering
                    break;
            }
        }
    }


    // get Financially delinquent vehicles for existing contracts
    public function getFinanciallyDelinquent()
    {

    }

//    public function rentCarFilter( Request $request)
//    {
//        $type = $request->input('status');
//
//        $query = Car::query();
//
//        if ($type == Car::STATUS_AVAILABLE) {
//            $query->where('status', '=', Car::STATUS_AVAILABLE)
//                ->whereDoesntHave('rents');
//        }
//
//        // Add more conditions here if you have more filters
//
//        $cars = $query->orderBy('created_at', 'desc')->paginate(10);
//
//        return view('admin.crud.car._table', compact('cars'));
//    }

    public function deleteInsurancePhoto(Request $request)
    {
        $car = Car::query()->findOrFail($request->car_id);

        // Delete the existing identity photo
        if ($car->insurance_photo) {
            ImageHelper::delete($car->insurance_photo);
            $car->insurance_photo = 0;
            $car->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }

    public function deleteFormPhoto(Request $request)
    {
        $car = Car::query()->findOrFail($request->car_id);

        // Delete the existing identity photo
        if ($car->form_photo) {
            ImageHelper::delete($car->form_photo);
            $car->form_photo = 0;
            $car->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }

    public function deleteOperatingImage(Request $request)
    {
        $car = Car::query()->findOrFail($request->car_id);

        // Delete the existing identity photo
        if ($car->operating_card_image) {
            ImageHelper::delete($car->operating_card_image);
            $car->operating_card_image = 0;
            $car->save();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }

    public function deletePhotos(Request $request)
    {
        // Find the document by its ID
        $doc = VehicleCheckRecordImage::query()->findOrFail($request->document_id);

        if ($doc)
        {
            $doc->delete();

            return response()->json([
                'success' => true,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => __('Document not found'),
        ], 404);
    }

    public function deleteTechnicalPhoto(Request $request)
    {
        $photo = VehicleCheckRecordImage::query()->findOrFail($request->photo_id);

        if ($photo)
        {
            $photo->delete();

            return response()->json([
                'success' => true,
            ]);
        }

    }

}

