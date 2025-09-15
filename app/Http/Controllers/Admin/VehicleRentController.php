<?php

namespace App\Http\Controllers\Admin;

use App\Events\CreateContract;
use App\Helper\ImageHelper;
use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ConfirmCarRentRequest;
use App\Http\Requests\RentRequest;
use App\Models\Accessory;
use App\Models\Car;
use App\Models\Driver;
use App\Models\TechnicalStatus;
use App\Models\User;
use App\Models\VehicleCheckRecordImage;
use App\Models\VehicleCheckRecords;
use App\Models\VehicleRent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use PhpParser\Token;

class VehicleRentController extends Controller
{
    public $search = 'rent';
    public $resource = 'تأجير مركبة';
    public $route = 'rents';
    public $permission = 'add_rent_vehicle';

    public function __construct()
    {
        view()->share('item', $this->resource);
        view()->share('search', $this->search);
        view()->share('route', $this->route);
        view()->share('permission', $this->permission);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rents = VehicleRent::query()->orderBy('created_at', 'desc')
                                     ->paginate(10);
        return view('admin.crud.vehicle-rent._table',compact('rents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $agents = User::all();
        $drivers = Driver::all();

        //        $cars = Car::query()->whereDoesntHave('rents', function ($query) {
//            $query->whereDate('expired_rent_date', '<=', now()); // Exclude cars with active rental
//        })->get();

//      $cars = Car::query()->whereDoesntHave('rents')->get();

//        $cars = Car::all();  // To Do : only the car that war not rent
        $cars = Car::query()->where('status', '!=', Car::STATUS_RENTED)->get();
        $accessories = Accessory::all();
        $technicalStatuses = TechnicalStatus::all();

        return view('admin.crud.vehicle-rent._create',compact('agents','drivers','cars','accessories','technicalStatuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RentRequest $request)
    {
        // Select only the fields you need from the first form.
        $data = $request->only([

//             'exit_time', 'advanced_amount', 'payment_type', 'optional_payment_way', 'notes',
            'user_id', 'driver_id', 'accessories',
            'payment_mechanism', 'number_of_installments', 'instalment_amount',
            'start_rent_date', 'expired_rent_date', 'rent_day_number',
            'car_id', 'price_before_tax', 'price_after_tax',
            'additional_hourly_rate', 'additional_price_per_kilometer', 'extra_hours',
            'open_daily_limit_for_km', 'daily_limit_for_km',

            // Also include technical car fields from the included blade:
            'fuel_type', 'meter_reading', 'oil_type', 'reflective_triangle_availability',
            'fire_extinguisher_availability', 'interior_screen_status', 'interior_upholstery_status',
            'tire_status', 'first_aid_kit_status', 'amount_of_fuel_available',
            'recall_date', 'oil_change_date', 'air_status', 'radio_recorder_status',
            'speedometer_status', 'cover_equipment', 'spare_wheel_status', 'key_status',
            'note_one', 'note_two','photos', 'exit_counter', 'technical_status_id',
        ]);

        if ($request->hasFile('photos')) {
            $uploadedPaths = [];
            foreach ($request->file('photos') as $photo) {
                $uploadedPaths[] = ImageHelper::add($photo, null, 'vehicle_check_images');
            }
            $data['photos'] = $uploadedPaths;
        }


        // (If you need to handle file uploads in this step, consider processing them separately.)

        // Save the data in a cookie for 30 minutes.
        Cookie::queue('vehicle_rent_data', json_encode($data), 30);

        // Redirect to the confirmation page.
        // Notice that we remove any vehicleRent_id parameter since nothing is stored in the DB yet.
        return redirect()->route('dashboard.rent.confirm')
            ->with('success', 'أكد تأجير السيارة من فضلك');
    }

//    public function store(RentRequest $request)
//    {
////dd($request->all());
//
//        $input = $request->except(
//            'user_id', 'driver_id', 'car_id',
//            'start_rent_date', 'expired_rent_date', 'rent_day_number',
//            'payment_mechanism', 'number_of_installments', 'instalment_amount',
//             'exit_time', 'advanced_amount', 'payment_type', 'optional_payment_way', 'notes',
//            'price_before_tax','price_after_tax' ,'is_confirmed'
//        );
//        $rent_input = $request->only(
//            'user_id', 'driver_id', 'car_id',
//            'start_rent_date', 'expired_rent_date', 'rent_day_number',
//            'payment_mechanism', 'number_of_installments', 'instalment_amount',
//             'exit_time', 'advanced_amount', 'payment_type', 'optional_payment_way', 'notes',
//            'price_before_tax','price_after_tax' ,'is_confirmed'
//        );
//
//        // Determine the value for daily_limit_for_km
//        $dailyLimitValue = $request->input('open_daily_limit_for_km') === 'open'
//            ? 'open'
//            : $request->input('daily_limit_for_km');
//
//        // Update the car with the relevant values
//        $car = Car::query()->where('id', $request->car_id)->first();
//        $car->additional_hourly_rate = $request->additional_hourly_rate;
//        $car->additional_price_per_kilometer = $request->additional_price_per_kilometer;
//        $car->daily_limit_for_km = $dailyLimitValue; // Store either "open" or the field value
//        $car->extra_hours = $request->extra_hours;
//        $car->status = Car::STATUS_RENTED;
//        $car->save();
//        $vehicleRent = VehicleRent::query()->create($rent_input);
////        $vehicleRent['is_confirmed']=0;
////        $vehicleRent->save();
//        $vehicleCheckRecords = VehicleCheckRecords::query()
//                                                    ->where('car_id',$request->car_id)
//                                                    ->first();
//
//        $vehicleCheckRecords->update($input);
////        $vehicleCheckRecords['vehicle_rent_id'] = $vehicleRent->id;
////        $vehicleCheckRecords['technical_status_id'] = $vehicleRent->technical_status_id;
////        $vehicleCheckRecords->save();
//
//        if($request->has('accessories'))
//        {
//            $accessories = $request->input('accessories', []);
//            $vehicleRent->accessories()->attach($accessories);
//        }else {
//            // Detach any existing accessories to effectively set it to null
//            $vehicleRent->accessories()->detach();
//        }
//
//        if ($request->hasFile('photos')) {
//
//            foreach ($request->file('photos') as $photo) {
//                $path = ImageHelper::add($photo, null, 'vehicle_check_images');
//
//                VehicleCheckRecordImage::query()->create([
//                    'path' => $path,
//                    'vehicle_check_record_id' => $vehicleCheckRecords->id,
//                    'vehicle_rent_id' => $vehicleRent->id,
//                    // If you have a company_rent_id value from the request or elsewhere, add it here.
//                    // 'company_rent_id' => $request->company_rent_id ?? null,
//                ]);
//            }
//        }
//
//        return redirect()->route('dashboard.rent.confirm', $vehicleRent->id)->with('success', 'أكد تأجير السيارة من فضلك');
//    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $rent = VehicleRent::with('user', 'driver', 'car', 'accessories')->find($id);
        $VehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $rent->car_id)->first();
        $images = VehicleCheckRecordImage::query()->where('vehicle_check_record_id',$VehicleCheckRecords->id)->get();
        return view('admin.crud.vehicle-rent._show',compact('rent','VehicleCheckRecords','images'));
    }

    /**
     * Show the form for editing the specified resource.
     */
        public function edit(string $id)
    {
        $agents = User::all();
        $drivers = Driver::all();
//        $un_rented_cars = Car::query()->whereDoesntHave('rents');
            $un_rented_cars = Car::query()->where('status', '!=', Car::STATUS_RENTED);
        $accessories = Accessory::all();
        $rent = VehicleRent::query()->with('accessories')->find($id);
        $VehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $rent->car_id)->first(); // just example for now
        $technicalStatuses = TechnicalStatus::all();
//        $selectedTechnicalStatuses = $VehicleCheckRecords->id;

//        $images = VehicleCheckRecordImage::query()->where('vehicle_rent_id',$id)->get();
        $images = VehicleCheckRecordImage::query()->where('vehicle_check_record_id',$VehicleCheckRecords->id)->get();
        // selected values

        $selectedAgent = $rent->user_id;
        $selectedDriver = $rent->driver_id;
        $selectedCar = Car::query()->where('id',$rent->car_id);
        $cars = $un_rented_cars->union($selectedCar)->get();

        return view('admin.crud.vehicle-rent._edit',
            compact('rent', 'agents', 'drivers', 'cars', 'accessories', 'VehicleCheckRecords',
            'selectedAgent', 'selectedDriver' ,'technicalStatuses','selectedCar', 'images' ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RentRequest $request, string $id)
    {
//        dd($request->all());
        $rent = VehicleRent::query()->find($id);

        $input = $request->except('user_id', 'driver_id', 'car_id',
            'start_rent_date', 'expired_rent_date', 'rent_day_number',
            'payment_mechanism', 'number_of_installments', 'instalment_amount',
             'exit_time', 'advanced_amount', 'payment_type', 'optional_payment_way', 'notes',
            'price_before_tax','price_after_tax');

        $rent_input = $request->only('user_id', 'driver_id', 'car_id',
            'start_rent_date', 'expired_rent_date', 'rent_day_number',
            'payment_mechanism', 'number_of_installments', 'instalment_amount',
             'exit_time', 'advanced_amount', 'payment_type', 'optional_payment_way', 'notes',
            'price_before_tax','price_after_tax');

        // Determine the value for daily_limit_for_km
        $dailyLimitValue = $request->input('open_daily_limit_for_km') === 'open' ? 'open'
            : $request->input('daily_limit_for_km');
        // Update the car with the relevant values
        $car = Car::query()->where('id', $request->car_id)->first();
        $car->additional_hourly_rate = $request->additional_hourly_rate;
        $car->additional_price_per_kilometer = $request->additional_price_per_kilometer;
        $car->daily_limit_for_km = $dailyLimitValue; // Store either "open" or the field value
        $car->extra_hours = $request->extra_hours;
        $car->status = Car::STATUS_RENTED;
        $car->update();
//        $vehicleRent = VehicleRent::query()->create($rent_input);
//        $vehicleCheckRecords = VehicleCheckRecords::query()->create($input);
//        $vehicleCheckRecords['vehicle_rent_id'] = $vehicleRent->id;
//        $vehicleCheckRecords->save();

        if($request->has('accessories'))
        {
            $accessories = $request->input('accessories', []);
            $rent->accessories()->sync($accessories);
        }


        $rent->update($rent_input);
        $vehicleCheckRecord = VehicleCheckRecords::query()
                                                        ->where('car_id',$request->car_id)
                                                        ->first();
        $vehicleCheckRecord->update($input);
        if ($request->hasFile('photos')) {

            foreach ($request->file('photos') as $photo) {
                // Store the photo in a folder called "vehicle_check_images" on the public disk.
                // You can adjust the storage path or disk as needed.
//                $path = $photo->store('vehicle_check_images', 'public');
                $path = ImageHelper::add($photo, null, 'vehicle_check_images');

                // Create a new record in the VehicleCheckRecordImage table
                VehicleCheckRecordImage::query()->create([
                    'path' => $path,
                    'vehicle_check_record_id' => $vehicleCheckRecord->id,
                    'vehicle_rent_id' => $rent->id ?? null,
                    // If you have a company_rent_id value from the request or elsewhere, add it here.
                    // 'company_rent_id' => $request->company_rent_id ?? null,
                ]);
            }
        }
        return redirect()->route('dashboard.rents.index')->with('success', 'تم تعديل تأجير مركبة بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VehicleRent $rent)
    {
//        VehicleCheckRecords::query()->where('vehicle_rent_id', $rent->id)->first()->delete();
        $rent->accessories()->detach();
        $rent->delete();
        return redirect()->route('dashboard.rents.index')->with('success', 'تم حذف تأجير مركبة بنجاح');
    }

    public function rentConfirm()
    {
        // Retrieve the saved data from the cookie.
        $data = json_decode(Cookie::get('vehicle_rent_data'), true);

        if (!$data) {
            return redirect()->route('dashboard.rents.create')
                ->with('error', 'لا توجد بيانات تأجير محفوظة.');
        }

        // Fetch additional details from the database using IDs from the cookie.
        $user = User::find($data['user_id']);
        $car  = Car::find($data['car_id']);

        // You can also fetch related models (e.g. ManufacturerCompany, CarModel) if needed.

        // Pass both the raw data and the extra models to the view.
        return view('admin.crud.vehicle-rent._confirm', compact('data', 'user', 'car'));
    }


//    public function rentConfirm($vehicleRent_id)
//    {
//        $rentCar = VehicleRent::query()->find($vehicleRent_id);
//        return view('admin.crud.vehicle-rent._confirm',compact('rentCar'));
//    }

    public function rentConfirmStore(ConfirmCarRentRequest $request)
    {
        // Retrieve cookie data
        $cookieData = json_decode(Cookie::get('vehicle_rent_data'), true);
//        dd($cookieData);
        if (!$cookieData) {
            return redirect()->route('dashboard.rents.create')
                ->with('error', 'بيانات التأجير مفقودة.');
        }

        // Merge cookie data with final form data (the final form may add fields like exit_time, advanced_amount, etc.)
        $finalData = array_merge($cookieData, $request->all());
//        dd($finalData);
        // Process the daily limit field as before:
        $dailyLimitValue = (isset($finalData['open_daily_limit_for_km']) && $finalData['open_daily_limit_for_km'] === 'open')
            ? 'open'
            : $finalData['daily_limit_for_km'];

        // Update the Car record:
        $car = Car::query()->find($finalData['car_id']);
        $car->additional_hourly_rate = $finalData['additional_hourly_rate'];
        $car->additional_price_per_kilometer = $finalData['additional_price_per_kilometer'];
        $car->daily_limit_for_km = $dailyLimitValue;
        $car->extra_hours = $finalData['extra_hours'];
        $car->status = Car::STATUS_RENTED;
        $car->save();

        // Prepare data for VehicleRent (only the fields that belong to the vehicle_rents table).
        $rentInput = [
            'user_id'              => $finalData['user_id'],
            'driver_id'            => $finalData['driver_id'],
            'car_id'               => $finalData['car_id'],
            'start_rent_date'      => $finalData['start_rent_date'],
            'expired_rent_date'    => $finalData['expired_rent_date'],
            'rent_day_number'      => $finalData['rent_day_number'],
            'payment_mechanism'    => $finalData['payment_mechanism'] ?? null,
            'number_of_installments'=> $finalData['number_of_installments'] ?? null,
            'instalment_amount'    => $finalData['instalment_amount'] ?? null,
            'exit_time'            => $finalData['exit_time'] ?? null,
            'advanced_amount'      => $finalData['advanced_amount'] ?? null,
            'payment_type'         => $finalData['payment_type'] ?? null,
            'optional_payment_way' => $finalData['optional_payment_way'] ?? null,
            'notes'                => $finalData['notes'] ?? null,
            'price_before_tax'     => $finalData['price_before_tax'],
            'price_after_tax'      => $finalData['price_after_tax'],
        ];

        // Create the VehicleRent record.
        $vehicleRent = VehicleRent::query()->create($rentInput);

        // Attach accessories if provided.
        if (isset($finalData['accessories'])) {
            $vehicleRent->accessories()->attach($finalData['accessories']);
        }

        // Create (or update) the VehicleCheckRecords.
        // In this example, we check if one already exists for the car; otherwise, we create a new one.
        $vehicleCheckRecord = VehicleCheckRecords::query()->firstOrNew(['car_id' => $finalData['car_id']]);
        $vehicleCheckRecord->fill([
            'fuel_type'                         => $finalData['fuel_type'] ?? '',
            'meter_reading'                     => $finalData['meter_reading'] ?? '',
            'oil_type'                          => $finalData['oil_type'] ?? '',
            'reflective_triangle_availability'  => $finalData['reflective_triangle_availability'] ?? '',
            'fire_extinguisher_availability'     => $finalData['fire_extinguisher_availability'] ?? '',
            'interior_screen_status'            => $finalData['interior_screen_status'] ?? '',
            'interior_upholstery_status'         => $finalData['interior_upholstery_status'] ?? '',
            'tire_status'                       => $finalData['tire_status'] ?? '',
            'first_aid_kit_status'              => $finalData['first_aid_kit_status'] ?? '',
            'amount_of_fuel_available'          => $finalData['amount_of_fuel_available'] ?? '',
            'recall_date'                       => $finalData['recall_date'] ?? null,
            'oil_change_date'                   => $finalData['oil_change_date'] ?? null,
            'air_status'                        => $finalData['air_status'] ?? '',
            'radio_recorder_status'             => $finalData['radio_recorder_status'] ?? '',
            'speedometer_status'                => $finalData['speedometer_status'] ?? '',
            'cover_equipment'                   => $finalData['cover_equipment'] ?? '',
            'spare_wheel_status'                => $finalData['spare_wheel_status'] ?? '',
            'key_status'                        => $finalData['key_status'] ?? '',
            'note_one'                          => $finalData['note_one'] ?? '',
            'note_two'                          => $finalData['note_two'] ?? '',
            'exit_counter'                      => $finalData['exit_counter'] ?? 0,
            'technical_status_id'               => $finalData['technical_status_id'] ?? null,
        ]);
        $vehicleCheckRecord->save();

//                if ($request->hasFile('photos')) {
//
//            foreach ($request->file('photos') as $photo) {
//                $path = ImageHelper::add($photo, null, 'vehicle_check_images');
//
//                VehicleCheckRecordImage::query()->create([
//                    'path' => $path,
//                    'vehicle_check_record_id' => $vehicleCheckRecords->id,
//                    'vehicle_rent_id' => $vehicleRent->id,
//                    // If you have a company_rent_id value from the request or elsewhere, add it here.
//                    // 'company_rent_id' => $request->company_rent_id ?? null,
//                ]);
//            }
//        }

        // Process file uploads (if photos were uploaded in the final form)

        // Process photos stored in cookie data (instead of from the request)
        if (isset($cookieData['photos']) && is_array($cookieData['photos'])) {
            foreach ($cookieData['photos'] as $photoPath) {
                \App\Models\VehicleCheckRecordImage::create([
                    'path' => $photoPath, // Use the already processed file path
                    'vehicle_check_record_id' => $vehicleCheckRecord->id,
                    'vehicle_rent_id' => $vehicleRent->id,
                ]);
            }
        }



        // Clear the cookie
        Cookie::queue(Cookie::forget('vehicle_rent_data'));

        // Optionally fire any events (for example, creating a contract)
        event(new \App\Events\CreateContract($vehicleRent));

        return redirect()->route('dashboard.rents.index')
            ->with('success', 'تم إضافة تأجير مركبة بنجاح');
    }


//    public function rentConfirmStore(ConfirmCarRentRequest $request ,  $vehicleRent_id)
//    {
//        $rentCar = VehicleRent::query()->find($vehicleRent_id);
//        $rentCar->update($request->all());
//        $rentCar['is_confirmed']=1;
//        $rentCar->save();
//
//        event( new CreateContract($rentCar) );
//
//        return redirect()->route('dashboard.rents.index')->with('success', 'تم إضافة تأجير مركبة بنجاح');
//    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('search'); // Get the search term from the request

        $rents = VehicleRent::query()
            ->join('users', 'vehicle_rents.user_id', '=', 'users.id') // Join with User model
            ->join('drivers', 'vehicle_rents.driver_id', '=', 'drivers.id') // Join with Driver model
            ->join('cars', 'vehicle_rents.car_id', '=', 'cars.id') // Join with Car model
            ->leftJoin('vehicle_check_records', 'vehicle_rents.id', '=', 'vehicle_check_records.vehicle_rent_id') // Join with VehicleCheckRecords
            ->leftJoin('contracts', 'vehicle_rents.id', '=', 'contracts.vehicle_rent_id') // Join with Contract
            ->where(function ($query) use ($searchTerm) {
                // Search in VehicleRent model fields
                foreach (['start_rent_date', 'expired_rent_date', 'rent_day_number',
                             'payment_mechanism', 'number_of_installments', 'instalment_amount',
                              'exit_time', 'advanced_amount', 'payment_type', 'optional_payment_way',
                             'notes'] as $attribute) {
                    $query->orWhere('vehicle_rents.' . $attribute, 'like', '%' . $searchTerm . '%');
                }

                // Search in User model fields
                $query->orWhere(function ($query) use ($searchTerm) {
                    foreach (['name', 'email'] as $attribute) {
                        $query->orWhere('users.' . $attribute, 'like', '%' . $searchTerm . '%');
                    }
                });

                // Search in Driver model fields
                $query->orWhere(function ($query) use ($searchTerm) {
                    foreach (['name', 'phone_number'] as $attribute) {
                        $query->orWhere('drivers.' . $attribute, 'like', '%' . $searchTerm . '%');
                    }
                });

                // Search in Car model fields
                $query->orWhere(function ($query) use ($searchTerm) {
                    foreach (['vehicle_chassis_number'] as $attribute) {
                        $query->orWhere('cars.' . $attribute, 'like', '%' . $searchTerm . '%');
                    }
                });

                // Search in VehicleCheckRecords model fields
                $query->orWhere(function ($query) use ($searchTerm) {
                    foreach (['fuel_type', 'meter_reading', 'oil_type', 'reflective_triangle_availability',
                                 'fire_extinguisher_availability', 'interior_screen_status', 'interior_upholstery_status',
                                 'tire_status', 'first_aid_kit_status', 'amount_of_fuel_available', 'recall_date',
                                 'oil_change_date', 'air_status', 'radio_recorder_status',
                                 'speedometer_status', 'cover_equipment', 'spare_wheel_status', 'key_status', 'technical_status',
                                 'note_one', 'note_two' ,] as $attribute) {
                        $query->orWhere('vehicle_check_records.' . $attribute, 'like', '%' . $searchTerm . '%');
                    }
                });

            })
            ->select(
                'vehicle_rents.*',
                'users.name as user_name',
                'drivers.name as driver_name',
                'cars.vehicle_chassis_number',
                'vehicle_check_records.technical_status',
            ) // Select relevant fields
            ->paginate(10);

        return view('admin.crud.vehicle-rent._table', compact('rents'));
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


}
