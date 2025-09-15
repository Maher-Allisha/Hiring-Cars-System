<?php

namespace App\Http\Controllers\Admin;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Car;
use App\Models\Driver;
use App\Models\ReceiveCar;
use App\Models\TechnicalStatus;
use App\Models\TransponderCar;
use App\Models\VehicleCheckRecords;
use Illuminate\Http\Request;

class ReceiveController extends Controller
{
    public $search = 'receive';
    public $resource = ('receive.receive');
    public $route = 'receives';

    public function __construct()
    {
        view()->share('item', $this->resource);
        view()->share('search', $this->search);
        view()->share('route', $this->route);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $receives = TransponderCar::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.receive._table',compact('receives'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $receiveCar = TransponderCar::query()->find($id);
        if($receiveCar)
        {
            $VehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $receiveCar->car_id)->first();
            return view('admin.crud.receive._show',compact('receiveCar','VehicleCheckRecords'));
        }else
        {
            return  response()->json('لم يتم استلام هذه السيرة بعد');
        }

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $receive = TransponderCar::query()->find($id);
        if($receive)
        {
            $cars = Car::all();
            $branches = Branch::all();
            $drivers = Driver::all();
            $VehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $receive->car_id)->first();
            $technicalStatuses = TechnicalStatus::all();

            $selectedDriver = $receive->driver_id;
            $selectedBranch = $receive->branch_id;
            return view('admin.crud.receive._edit',compact('receive','cars','branches',
                'drivers','VehicleCheckRecords','selectedDriver','selectedBranch','technicalStatuses'));
        }
        else
        {
            return  response()->json('لم يتم استلام هذه السيرة بعد');
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $receive = TransponderCar::query()->find($id);
        $input = $request->except('note', 'car_id', 'branch_id', 'driver_id','car_status');
        $transponderCar_input = $request->only('note', 'car_id', 'branch_id', 'driver_id','car_status');
        $receive->update($transponderCar_input);
        $VehicleCheckRecords = VehicleCheckRecords::query()->where('car_id', $receive->car_id)->first();
        $VehicleCheckRecords->update($input);

        return redirect()->route('dashboard.receives.index')->with('success', __('receive.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
//    public function destroy(string $id)
//    {
//        TransponderCar::query()->find($id)->delete();
//        return redirect()->route('dashboard.receives.index')->with('success', 'تم حذف السيارة المستلمة بنجاح');
//    }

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
//        $query = TransponderCar::query();
//        if ($request->has('search')) {
//            $searchTerm = $request->input('search');
//            SearchHelper::search($query, $searchTerm);
//        }
//        $receives = $query->orderBy('created_at', 'desc')->paginate('10');
//        return view('admin.crud.receive._table', compact('receives'));
//    }

//    public function updateStatus(Request $request, $id)
//    {
//        $receive = TransponderCar::query()->findOrFail($id);
//        $receive->car_status = $request->car_status;
//        $receive->save();
//
//        return response()->json(['success' => true]);
//    }
}
