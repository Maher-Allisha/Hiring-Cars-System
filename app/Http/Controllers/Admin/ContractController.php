<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContractRequest;
use App\Http\Requests\SaveContract;
use App\Http\Requests\UpdateExtendContractRequest;
use App\Models\Accessory;
use App\Models\Car;
use App\Models\CompanyRent;
use App\Models\Contract;
use App\Models\CustomerFollowUp;
use App\Models\Driver;
use App\Models\TechnicalStatus;
use App\Models\User;
use App\Models\VehicleCheckRecordImage;
use App\Models\VehicleCheckRecords;
use App\Models\VehicleRent;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    public $search = 'contract';
    public $resource = 'عقد';
    public $route = 'contracts';
    public $permission = 'add_contract';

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
        $contractRents = Contract::query()->where('status','=','opened')->orderBy('created_at', 'desc')->paginate(10);
//        $contractRents = Contract::query()->where('status','=','opened')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.crud.contract._table',compact('contractRents'));
    }

    public function suspensionContracts()
    {
        $contractRents = Contract::query()->where('status','=','suspension')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.crud.contract._table-suspension',compact('contractRents'));
    }
    public function extensionContracts()
    {
        $contractRents = Contract::query()->where('status','=','extension')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.crud.contract._table-extension',compact('contractRents'));
    }
    public function closureContracts()
    {
        $contractRents = Contract::query()->where('status','=','closure of the contract')->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.crud.contract._table-closure',compact('contractRents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rentIDs = VehicleRent::query()->orderBy('created_at', 'desc')->get();
        return view('admin.crud.contract._create',compact('rentIDs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContractRequest $request)
    {
        $contract = Contract::query()->create([
            'vehicle_rent_id' => $request->vehicle_rent_id,
            'agent_name' => $request->agent_name,
            'car_type' => $request->car_type,
            'car_serial_number' => $request->car_serial_number,
            'plate_number' => $request->plate_number,
            'start_rent_date' => $request->start_rent_date,
            'expired_rent_date' => $request->expired_rent_date,
            'notes' => $request->notes,
            'employee_name' => $request->employee_name,
            'communication_type' => $request->communication_type,
            'communication_date' => $request->communication_date,
            'payment_date' => $request->payment_date,
            'customer_response' => $request->customer_response,
            'paid' => $request->has('paid') ? true : false,
            'payment_type' => $request->payment_type ?? null,
            'payment_amount' => $request->payment_amount ?? null,
        ]);

        $contract->status = $request->status;
        if ($request->status === 'closure of the contract') {
            $contract->closure_choice = $request->closure_choice;
            // Handle debt notes if 'Transfer to debt with notes' is selected
            if ($request->closure_choice === 'Transfer to debt with notes') {
                $contract->debt_notes = $request->debt_notes;
            } else {
                $contract->debt_notes = null;  // Clear debt notes if another option is selected
            }
        } else {
            // Clear closure related fields if status is not 'closure of the contract'
            $contract->closure_choice = null;
            $contract->debt_notes = null;
        }
        $contract->save();


        return redirect()->route('dashboard.contracts.index')->with('success', 'تم اضافة عقد بنجاح');
    }

//    public function confirmForm($contract_id)
//    {
//        return view('admin.crud.contract._confirm',compact('contract_id'));
//    }

//    public function saveContact(SaveContract $request , $contract_id)
//        {
//            $contract = Contract::query()->where('id',$contract_id)->first();
//
////            $contract->employee_name = $request->employee_name;
////            $contract->communication_type = $request->communication_type;
////            $contract->communication_date = $request->communication_date;
////            $contract->payment_date = $request->payment_date;
////            $contract->customer_response = $request->customer_response;
//            // new
////            $contract->paid = $request->has('paid') ? true : false;
//
//            // Handle the additional payment fields
////            $contract->payment_type = $request->payment_type ?? null;
////            $contract->payment_amount = $request->payment_amount ?? null;
//
//            // Handle the status field and conditional closure options
//            $contract->status = $request->status;
//            if ($request->status === 'closure of the contract') {
//                $contract->closure_choice = $request->closure_choice;
//                // Handle debt notes if 'Transfer to debt with notes' is selected
//                if ($request->closure_choice === 'Transfer to debt with notes') {
//                    $contract->debt_notes = $request->debt_notes;
//                } else {
//                    $contract->debt_notes = null;  // Clear debt notes if another option is selected
//                }
//            } else {
//                // Clear closure related fields if status is not 'closure of the contract'
//                $contract->closure_choice = null;
//                $contract->debt_notes = null;
//            }
//            $contract->save();
//
//            return response()->json(['message' => 'Contract updated successfully']);
//        }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $contractRent = Contract::query()->find($id);
        $customerFollowUps = CustomerFollowUp::query()->orderBy('created_at', 'desc')->where('contract_id',$id)->get();
        return view('admin.crud.contract._show',compact('contractRent','customerFollowUps'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $contractRent = Contract::query()->find($id);
        $rentIDs = VehicleRent::all();
        $selectRentId = $contractRent->vehicle_rent_id;
        $customerFollowUps = CustomerFollowUp::query()->orderBy('created_at', 'desc')->where('contract_id',$id)->get();
        return view('admin.crud.contract._edit',compact('contractRent','rentIDs','selectRentId','customerFollowUps'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $contract =  Contract::query()->find($id);
        $input = $request->except('status', 'paid', 'payment_type', 'payment_amount');
        $contract->update($input);

        $contract->paid = $request->has('paid') ? true : false;
        $contract->payment_type = $request->payment_type ?? null;
        $contract->payment_amount = $request->payment_amount ?? null;

        $contract->status = $request->status;
        if ($request->status === 'closure of the contract') {
            $contract->closure_choice = $request->closure_choice;
            // Handle debt notes if 'Transfer to debt with notes' is selected
            if ($request->closure_choice === 'Transfer to debt with notes') {
                $contract->debt_notes = $request->debt_notes;
            } else {
                $contract->debt_notes = null;  // Clear debt notes if another option is selected
            }
        } else {
            // Clear closure related fields if status is not 'closure of the contract'
            $contract->closure_choice = null;
            $contract->debt_notes = null;
        }
        $contract->save();


        return redirect()->route('dashboard.contracts.index')->with('success', 'تم تعديل عقد بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Contract::query()->find($id)->delete();
        return redirect()->route('dashboard.contracts.index')->with('success','contract deleted right');

    }

    public function getContractData($id)
    {
//        $contractId = $request->input('vehicle_rent_id');
        $contract = VehicleRent::with(['user', 'car.carType','driver','vehicleCheckRecords'])->find($id);

        if ($contract) {
            return response()->json([
                'user_name' => $contract->user->name,
                'car_type' => $contract->car->carType->name,
                'car_serial_number' => $contract->car->car_serial_number,
                'plate_number' => $contract->car->plate_number,
                'start_rent_date' => $contract->start_rent_date,
                'expired_rent_date' => $contract->expired_rent_date,
                'driver_name' => $contract->driver->name, // Driver's name
                'payment_mechanism' => $contract->payment_mechanism,
                'first_payment' => $contract->first_payment,
                'number_of_installments' => $contract->number_of_installments,
                'instalment_amount' => $contract->instalment_amount,
                //
                // VehicleCheckRecords data
                'fuel_type' => $contract->vehicleCheckRecords->fuel_type,
                'meter_reading' => $contract->vehicleCheckRecords->meter_reading,
                'oil_type' => $contract->vehicleCheckRecords->oil_type,
                'reflective_triangle_availability' => $contract->vehicleCheckRecords->reflective_triangle_availability,
                'fire_extinguisher_availability' => $contract->vehicleCheckRecords->fire_extinguisher_availability,
                'interior_screen_status' => $contract->vehicleCheckRecords->interior_screen_status,
                'interior_upholstery_status' => $contract->vehicleCheckRecords->interior_upholstery_status,
                'tire_status' => $contract->vehicleCheckRecords->tire_status,
                'first_aid_kit_status' => $contract->vehicleCheckRecords->first_aid_kit_status,
                'amount_of_fuel_available' => $contract->vehicleCheckRecords->amount_of_fuel_available,
                'recall_date' => $contract->vehicleCheckRecords->recall_date,
                'oil_change_date' => $contract->vehicleCheckRecords->oil_change_date,
                'air_status' => $contract->vehicleCheckRecords->air_status,
                'radio_recorder_status' => $contract->vehicleCheckRecords->radio_recorder_status,
                'speedometer_status' => $contract->vehicleCheckRecords->speedometer_status,
                'cover_equipment' => $contract->vehicleCheckRecords->cover_equipment,
                'spare_wheel_status' => $contract->vehicleCheckRecords->spare_wheel_status,
                'key_status' => $contract->vehicleCheckRecords->key_status,
                'technical_status' => $contract->vehicleCheckRecords->technical_status,
                'note_one' => $contract->vehicleCheckRecords->note_one,
                'note_two' => $contract->vehicleCheckRecords->note_two,
            ]);
        }

        return response()->json(['error' => 'Contract not found'], 404);
    }

    public function indexClosureContracts()
    {
        $closedContracts = Contract::query()->where('status', 'closure of the contract')->paginate(10);
        return view('admin.crud.contract.closed-contracts._table', compact('closedContracts'));
    }

    public function editClosureContracts($id)
    {
        $closedContract = Contract::query()->where('id', $id)->first();
        return view('admin.crud.contract.closed-contracts._edit', compact('closedContract'));
    }

    public function updateClosureContracts(Request $request, $id)
    {
// Validate the incoming request data
        $request->validate([
            'employee_name' => 'required|string|max:255',
            'communication_type' => 'nullable|string|max:255',
            'communication_date' => 'nullable|date',
            'payment_date' => 'nullable|date',
            'customer_response' => 'nullable|string',
            'paid' => 'nullable|boolean',
            'payment_amount' => 'nullable|numeric',
            'payment_type' => 'nullable|in:Traffic violations,fines',
            'status' => 'required|string|in:suspension,extension,closure of the contract',
            'closure_choice' => 'nullable|string|in:Pay the full amount,Transfer to debt with notes',
            'debt_notes' => 'nullable|string',
        ]);

        // Find the contract by its ID
        $contract = Contract::findOrFail($id);

        // Update the contract with the validated data
        $contract->employee_name = $request->input('employee_name');
        $contract->communication_type = $request->input('communication_type');
        $contract->communication_date = $request->input('communication_date');
        $contract->payment_date = $request->input('payment_date');
        $contract->customer_response = $request->input('customer_response');
        $contract->paid = $request->has('paid') ? 1 : 0; // If checkbox is checked, set paid to 1
        $contract->payment_amount = $request->input('payment_amount');
        $contract->payment_type = $request->input('payment_type');
        $contract->status = $request->input('status');
        $contract->closure_choice = $request->input('closure_choice');

        // Update debt notes if the closure choice is 'Transfer to debt with notes'
        if ($contract->closure_choice === 'Transfer to debt with notes') {
            $contract->debt_notes = $request->input('debt_notes');
        } else {
            $contract->debt_notes = null; // Clear debt notes if not applicable
        }

        // Save the updated contract
        $contract->save();

        // Redirect back with a success message
        return redirect()->route('dashboard.closure_contracts')->with('success', 'تم تحديث العقد بنجاح');

    }

    public function showClosureContracts($id)
    {
        $closedContract= Contract::query()->find($id);
        return view('admin.crud.contract.closed-contracts._show', compact('closedContract'));
    }

    public function updateStatus(Request $request)
    {
        $contractId = $request->input('contract_id');
        $newStatus = $request->input('status');

        // Find the contract and update its status accordingly.
        $contract = Contract::query()->findOrFail($contractId);
        $contract->status = $newStatus;
        $contract->save();

        // Return a JSON response.
        return response()->json(['success' => true, 'message' => 'Status updated']);
    }
    public function editExtendContract($id)
    {
        $contract = Contract::query()->find($id);
        $contract_id = $id;
        $agents = User::all();
        $drivers = Driver::all();
        $un_rented_cars = Car::query()->where('status', '!=', Car::STATUS_RENTED);
        $accessories = Accessory::all();
        if(is_null($contract->vehicle_rent_id))
        {
            $rent = CompanyRent::query()->with('accessories')->where('id',$contract->company_rent_id)->first();
        }
        else
        {
            $rent = VehicleRent::query()->with('accessories')->where('id',$contract->vehicle_rent_id)->first();
        }


        $selectedAgent = $rent->user_id;
        $selectedDriver = $rent->driver_id;
        $selectedCar = Car::query()->where('id',$rent->car_id);
        $cars = $un_rented_cars->union($selectedCar)->get();

        return view('admin.crud.contract._edit-extend-contract',
            compact('rent', 'agents', 'drivers', 'cars', 'accessories', 'selectedAgent', 'selectedDriver','contract_id'));
    }

    public function updateExtendContract(UpdateExtendContractRequest $request , $id)
    {
//        dd($request->all());
        $contract = Contract::query()->find($id);

//        dd($contract->vehicle_rent_id);

        if(is_null($contract->vehicle_rent_id))
        {
            $company_rent = CompanyRent::query()->with('accessories')->where('id',$contract->company_rent_id)->first();
            $companyInput = $request->except(['additional_hourly_rate','additional_price_per_kilometer','extra_hours','daily_limit_for_km']);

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

            if($request->has('accessories'))
            {
                $accessories = $request->input('accessories', []);
                $company_rent->accessories()->sync($accessories);
            }
            $company_rent->update($companyInput);

            $contract->status = 'extension';
            $contract->save();

            return redirect()->route('dashboard.contracts.extensionContracts');
        }
        else
        {
            $vehicle_rent = VehicleRent::query()->with('accessories')->where('id',$contract->vehicle_rent_id)->first();
            $vehicleInput = $request->except(['additional_hourly_rate','additional_price_per_kilometer','extra_hours','daily_limit_for_km']);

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

            if($request->has('accessories'))
            {
                $accessories = $request->input('accessories', []);
                $vehicle_rent->accessories()->sync($accessories);
            }
            $vehicle_rent->update($vehicleInput);

            $contract->status = 'extension';
            $contract->save();

            return redirect()->route('dashboard.contracts.extensionContracts');
        }

    }


//    public function showAgentContinue($id)
//    {
//        $contract = Contract::query()->find($id);
//        return view('admin.crud.contract._agent-continue',compact('contract'));
//    }

}
