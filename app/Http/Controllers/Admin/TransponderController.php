<?php

namespace App\Http\Controllers\Admin;

use App\Helper\ImageHelper;
use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\TransponderCarRequest;
use App\Models\Accessory;
use App\Models\Branch;
use App\Models\Car;
use App\Models\Driver;
use App\Models\TechnicalStatus;
use App\Models\TransponderCar;
use App\Models\VehicleCheckRecordImage;
use App\Models\VehicleCheckRecords;
use Illuminate\Http\Request;

class TransponderController extends Controller
{
    public $search = 'transponder';
    public $resource = 'transponder.transponder';
    public $route = 'transponders';
    public $permission = 'add_transponder';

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
        $transponders = TransponderCar::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.transponder._table',compact('transponders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cars = Car::all();
        $branches = Branch::all();
        $drivers = Driver::all();
        $technicalStatuses = TechnicalStatus::all();
        return view('admin.crud.transponder._create',compact('cars',
            'branches','drivers','technicalStatuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TransponderCarRequest $request)
    {

        $input = $request->except('note', 'car_id', 'branch_id', 'driver_id');
        $transponderCar_input = $request->only('note', 'car_id', 'branch_id', 'driver_id');

        TransponderCar::query()->create($transponderCar_input);
        $vehicleCheckRecord = VehicleCheckRecords::query()->where('car_id',$request->car_id)->first();
//        $vehicleCheckRecord = VehicleCheckRecords::query()->create($input);
        $vehicleCheckRecord->update($input);
        if ($request->hasFile('photos')) {

            foreach ($request->file('photos') as $photo) {

                $path = ImageHelper::add($photo, null, 'vehicle_check_images');

                VehicleCheckRecordImage::query()->create([
                    'path' => $path,
                    'vehicle_check_record_id' => $vehicleCheckRecord->id,
                ]);
            }
        }
        return redirect()->route('dashboard.transponders.index')->with('success', __('transponder.add_message'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transponder = TransponderCar::query()->find($id);
        if($transponder)
        {
            $VehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $transponder->car_id)->first();
            return view('admin.crud.transponder._show',compact('transponder','VehicleCheckRecords'));
        }else
        {
            return redirect()->back()->with('success', __('transponder.show_message'));
        }

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cars = Car::all();
        $branches = Branch::all();
        $drivers = Driver::all();
        $transponder = TransponderCar::query()->find($id);
        $technicalStatuses = TechnicalStatus::all();


        $select_cars =$transponder->car_id;
        $select_branches =$transponder->branch_id;
        $select_drivers =$transponder->driver_id;

        if($transponder){
            $VehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $transponder->car_id)->first();
            $images = VehicleCheckRecordImage::query()->where('vehicle_check_record_id',$VehicleCheckRecords->id)->get();
            return view('admin.crud.transponder._edit',
                    compact('transponder','cars','branches','drivers','VehicleCheckRecords',
                                     'select_cars','select_branches','select_drivers','technicalStatuses','images'));
        }else
        {
            return redirect()->back()->with('success', __('transponder.edit_message'));
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TransponderCarRequest $request, string $id)
    {
            $transponder = TransponderCar::query()->find($id);
            $input = $request->except('note', 'car_id', 'branch_id', 'driver_id');
            $transponderCar_input = $request->only('note', 'car_id', 'branch_id', 'driver_id');
            $transponder->update($transponderCar_input);
            $VehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $transponder->car_id)->first();
            $VehicleCheckRecords->update($input);
            if ($request->hasFile('photos')) {

                foreach ($request->file('photos') as $photo) {

                    $path = ImageHelper::add($photo, null, 'vehicle_check_images');

                    VehicleCheckRecordImage::query()->create([
                        'path' => $path,
                        'vehicle_check_record_id' => $VehicleCheckRecords->id,
                    ]);
                }
            }

            return redirect()->route('dashboard.transponders.index')->with('success', __('transponder.update_message'));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        VehicleCheckRecords::query()->where('transponder_car_id', $id)->first()->delete();
        TransponderCar::query()->where('id', $id)->first()->delete();
        return redirect()->route('dashboard.transponders.index')->with('success', __('transponder.delete_message'));
    }

    public function search(Request $request)
    {
        $searchTerm = $request->input('search'); // Get the search term from the request

        $transponders = TransponderCar::query()
            ->join('drivers', 'transponder_cars.driver_id', '=', 'drivers.id')
            ->join('branches', 'transponder_cars.branch_id', '=', 'branches.id') // Join with Branch model
            ->join('cars', 'transponder_cars.car_id', '=', 'cars.id') // Join with Car model
            ->where(function ($query) use ($searchTerm) {
                // Search in TransponderCar model fields
                foreach (['note', 'car_status'] as $attribute) {
                    $query->orWhere('transponder_cars.' . $attribute, 'like', '%' . $searchTerm . '%');
                }
                // Search in Driver model fields
                foreach (['name', 'email', 'phone_number'] as $attribute) {
                    $query->orWhere('drivers.' . $attribute, 'like', '%' . $searchTerm . '%');
                }
                // Search in Branch model fields
                foreach (['name'] as $attribute) { // Adjust these fields as necessary
                    $query->orWhere('branches.' . $attribute, 'like', '%' . $searchTerm . '%');
                }
                // Search in Car model fields
                foreach (['vehicle_chassis_number'] as $attribute) {
                    $query->orWhere('cars.' . $attribute, 'like', '%' . $searchTerm . '%');
                }
            })
            ->select(
                'transponder_cars.*',
                'drivers.name as driver_name',
                'branches.name as branch_name',
                'cars.vehicle_chassis_number'
            ) // Select relevant fields
            ->paginate(10);

        return view('admin.crud.transponder._table', compact('transponders')); // Return a view with the search results
    }


//    public function search(Request $request)
//    {
//
//        $query = TransponderCar::query();
//        if ($request->has('search')) {
//            $searchTerm = $request->input('search');
//            SearchHelper::search($query, $searchTerm);
//        }
//        $transponders = $query->orderBy('created_at', 'desc')->paginate('10');
//        return view('admin.crud.transponder._table', compact('transponders'));
//    }
}
