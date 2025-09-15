<?php

namespace App\Http\Controllers\Admin\Reports\VehicleReport;

use App\Http\Controllers\Controller;
use App\Http\Requests\VehicleRentNumberRequest;
use App\Http\Requests\VehicleTypeBranchRequest;
use App\Models\Branch;
use App\Models\Car;
use App\Models\VehicleRent;
use Illuminate\Http\Request;

class VehicleReportController extends Controller
{

// 3
    public function vehicleStatusForm()
    {
        $branches = Branch::query()->withCount([
            'cars',
            'cars as available_cars_count' => function ($query) {
                $query->where('status', Car::STATUS_AVAILABLE);
            },
            'cars as rented_cars_count' => function ($query) {
                $query->where('status', Car::STATUS_RENTED);
            },
            'cars as maintenance_service_cars_count' => function ($query) {
                $query->where('status', Car::STATUS_MAINTENANCE_SERVICE);
            },
            'cars as accident_cars_count' => function ($query) {
                $query->where('status', Car::STATUS_ACCIDENT);
            },
            'cars as not_active_cars_count' => function ($query) {
                $query->where('status', Car::STATUS_NOT_ACTIVE);
            },
            'cars as stolen_cars_count' => function ($query) {
                $query->where('status', Car::STATUS_STOLEN);
            },
        ])->paginate(10);

        return view('admin.crud.reports.vehicleReport._table-vehicle-status-filter', compact('branches'));
    }

// 5
    public function vehicleRentNumberForm()
    {
        return view('admin.crud.reports.vehicleReport._vehicle-rent-number-Form');
    }

    public function vehicleRentNumberResult(VehicleRentNumberRequest $request)
    {

        $carId = $request->car_id;
        $startDate = $request->start_date;
        $expiredDate = $request->expired_date;

        // Query to find matching rentals
        $rentedCars = VehicleRent::with('contract')->where('car_id', $carId)
                                          ->where(function ($query) use ($startDate, $expiredDate) {
                                    $query->whereBetween('start_rent_date', [$startDate, $expiredDate])
                                          ->orWhere(function ($query) use ($startDate, $expiredDate) {
                                    $query->where('start_rent_date', '>=', $startDate);
                                          });
                                          })
                                        ->paginate(10);

        return view('admin.crud.reports.vehicleReport._vehicle-rent-number-Form',compact('rentedCars'));

    }

// 6 vehicle type bt branch report

    public function vehicleTypeBranchForm()
    {
        return view('admin.crud.reports.vehicleReport._vehicle-type-branch-Form');
    }

    public function vehicleTypeBranchResult(VehicleTypeBranchRequest $request)
    {
        // Get the filters from the request

        $carTypeId = $request->input('car_type_id');
        $branchIds = $request->input('branch_id');

        // Query the cars
        $cars = Car::query()->where('car_type_id', $carTypeId)
            ->whereIn('branch_id', $branchIds)
            ->with(['carType', 'branch']) // Optional: Include relationships for display
            ->paginate(10);

        return view('admin.crud.reports.vehicleReport._vehicle-type-branch-Form', compact('cars'));

    }

// Company Vehicles Summary report

    public function companyVehiclesSummaryForm()
    {
        return view('admin.crud.reports.vehicleReport._company-vehicles-summary-Form');
    }
    public function companyVehiclesSummaryResult(Request $request)
    {
        // Define filter fields
        $filters = ['status', 'branch_id', 'car_type_id', 'manufacturer_company_id', 'car_model_id', 'manufacturing_year'];
        $allValues = ['All', 'الكل'];

        // Check if all filter values are 'All' or 'الكل'
        $allSelected = collect($request->only($filters))->every(function ($value) use ($allValues) {
            return in_array($value, $allValues);
        });
    //dd($allSelected);
        if ($allSelected) {
            // If all filters are 'All' or 'الكل', return all cars with pagination
            $cars = Car::query()->with(['branch', 'carType', 'manufacturerCompany', 'carModel'])->paginate(10);
        } else {
            // Start the query with eager loading for optimization
            $query = Car::query()->with(['branch', 'carType', 'manufacturerCompany', 'carModel']);

            // Apply filters dynamically if they are not 'All' or 'الكل'
            foreach ($filters as $filter) {
                if ($request->filled($filter) && !in_array($request->$filter, $allValues)) {
                    $query->where($filter, $request->$filter);
                }
            }

            // Execute the query and get results
            $cars = $query->paginate(10);
        }

        // Return the results to the view
        return view('admin.crud.reports.vehicleReport._company-vehicles-summary-Form', compact('cars'));
    }


//    public function companyVehiclesSummaryResult(Request $request)
//    {
////        dd($request->all());
//        // Start the query with eager loading for optimization
//        $query = Car::query()->with(['branch', 'carType', 'manufacturerCompany', 'carModel']);
//
//        // Dynamically apply filters only if the request contains them
//        $query->when($request->filled('status'), function ($q) use ($request) {
//            return $q->where('status', $request->status);
//        });
//
//        $query->when($request->filled('branch_id'), function ($q) use ($request) {
//            return $q->where('branch_id', $request->branch_id);
//        });
//
//        $query->when($request->filled('car_type_id'), function ($q) use ($request) {
//            return $q->where('car_type_id', $request->car_type_id);
//        });
//
//        $query->when($request->filled('manufacturer_company_id'), function ($q) use ($request) {
//            return $q->where('manufacturer_company_id', $request->manufacturer_company_id);
//        });
//
//        $query->when($request->filled('car_model_id'), function ($q) use ($request) {
//            return $q->where('car_model_id', $request->car_model_id);
//        });
//
//        $query->when($request->filled('manufacturing_year'), function ($q) use ($request) {
//            return $q->where('manufacturing_year', $request->manufacturing_year);
//        });
//
//        // Execute the query and get results
//        $cars = $query->paginate(10);
//
//        // Return the results to the view
//        return view('admin.crud.reports.vehicleReport._company-vehicles-summary-Form', compact('cars'));
//    }

    public function vehiclesRentDetailsForm()
    {
        return view('admin.crud.reports.vehicleReport._vehicles-rent-details-Form');
    }

    public function vehiclesRentDetailsResult(Request $request)
    {
        // Define filter fields
        $filters = ['start_date', 'expired_date', 'branch_id', 'user_id', 'car_id', 'contract_status'];
        $allValues = ['All', 'الكل'];

        // Check if all filter values are 'All' or 'الكل'
        $allSelected = collect($request->only($filters))->every(function ($value) use ($allValues) {
            return in_array($value, $allValues);
        });

        if ($allSelected) {
            // If all filters are 'All' or 'الكل', return all vehicle rents with pagination
            $vehicleRents = VehicleRent::query()->paginate(10);
        } else {
            // Start query
            $query = VehicleRent::query();

            // Apply filters dynamically if they are not 'All' or 'الكل'
            if ($request->filled('start_date') && !in_array($request->start_date, $allValues)) {
                $query->where('start_rent_date', '<=', $request->start_date);
            }

            if ($request->filled('expired_date') && !in_array($request->expired_date, $allValues)) {
                $query->where('expired_rent_date', '>=', $request->expired_date);
            }

            if ($request->filled('branch_id') && !in_array($request->branch_id, $allValues)) {
                $query->whereHas('car', function ($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                });
            }

            if ($request->filled('user_id') && !in_array($request->user_id, $allValues)) {
                $query->where('user_id', $request->user_id);
            }

            if ($request->filled('car_id') && !in_array($request->car_id, $allValues)) {
                $query->where('car_id', $request->car_id);
            }

            if ($request->filled('contract_status') && !in_array($request->contract_status, $allValues)) {
                $query->whereHas('contract', function ($q) use ($request) {
                    $q->where('status', $request->contract_status);
                });
            }

            // Get filtered results
            $vehicleRents = $query->paginate(10);
        }

        // Return to view with results
        return view('admin.crud.reports.vehicleReport._vehicles-rent-details-Form', compact('vehicleRents'));
    }


//    public function vehiclesRentDetailsResult(Request $request)
//    {
////        dd($request->all());
//        $query = VehicleRent::query();
//
//        // Apply filters dynamically based on user input
//        if ($request->filled('start_date')) {
//            $query->where('start_rent_date', '<=', $request->start_date);
//        }
//
//        if ($request->filled('expired_date')) {
//            $query->where('expired_rent_date', '>=', $request->expired_date);
//        }
//
//        if ($request->filled('branch_id')) {
//            $query->whereHas('car', function ($q) use ($request) {
//                $q->where('branch_id', $request->branch_id);
//            });
//        }
//
//        if ($request->filled('user_id')) {
//            $query->where('user_id', $request->user_id);
//        }
//
//        if ($request->filled('car_id')) {
//            $query->where('car_id', $request->car_id);
//        }
//
//        if ($request->filled('contract_status')) {
//            $query->whereHas('contract', function ($q) use ($request) {
//                $q->where('status', $request->contract_status);
//            });
//        }
//
//        // Get filtered results
//        $vehicleRents = $query->paginate(10);
//
//        // Return to view with results
//        return view('admin.crud.reports.vehicleReport._vehicles-rent-details-Form', compact('vehicleRents'));
//    }

    public function dailyVehicleMovementForm()
    {
        return view('admin.crud.reports.vehicleReport._daily-vehicle-movement-Form');
    }

    public function dailyVehicleMovementResult(Request $request)
    {
        // Define filter fields
        $filters = ['start_date', 'expired_date', 'branch_id', 'car_id', 'contract_status'];
        $allValues = ['All', 'الكل'];

        // Check if all filter values are 'All' or 'الكل'
        $allSelected = collect($request->only($filters))->every(function ($value) use ($allValues) {
            return in_array($value, $allValues);
        });

        if ($allSelected) {
            // If all filters are 'All' or 'الكل', return all vehicle rents with pagination
            $vehicleRents = VehicleRent::query()->paginate(10);
        } else {
            // Start query
            $query = VehicleRent::query();

            // Apply filters dynamically if they are not 'All' or 'الكل'
            if ($request->filled('start_date') && !in_array($request->start_date, $allValues)) {
                $query->where('start_rent_date', '<=', $request->start_date);
            }

            if ($request->filled('expired_date') && !in_array($request->expired_date, $allValues)) {
                $query->where('expired_rent_date', '>=', $request->expired_date);
            }

            if ($request->filled('branch_id') && !in_array($request->branch_id, $allValues)) {
                // Since branch_id may be an array, use whereIn instead of where
                $query->whereHas('car', function ($q) use ($request) {
                    $q->whereIn('branch_id', (array) $request->branch_id);
                });
            }

            if ($request->filled('car_id') && !in_array($request->car_id, $allValues)) {
                $query->where('car_id', $request->car_id);
            }

            if ($request->filled('contract_status') && !in_array($request->contract_status, $allValues)) {
                $query->whereHas('contract', function ($q) use ($request) {
                    $q->where('status', $request->contract_status);
                });
            }

            // Get filtered results
            $vehicleRents = $query->paginate(10);
        }

        // Return to view with results
        return view('admin.crud.reports.vehicleReport._daily-vehicle-movement-Form', compact('vehicleRents'));
    }


//    public function dailyVehicleMovementResult(Request $request)
//    {
////        dd($request->all());
//        $query = VehicleRent::query();
//
//        // Apply filters dynamically based on user input
//        if ($request->filled('start_date')) {
//            $query->where('start_rent_date', '<=', $request->start_date);
//        }
//
//        if ($request->filled('expired_date')) {
//            $query->where('expired_rent_date', '>=', $request->expired_date);
//        }
//
//        if ($request->filled('branch_id')) {
//            $query->whereHas('car', function ($q) use ($request) {
//                $q->whereIn('branch_id', $request->branch_id);
//            });
//        }
//
//        if ($request->filled('car_id')) {
//            $query->where('car_id', $request->car_id);
//        }
//
//        if ($request->filled('contract_status')) {
//            $query->whereHas('contract', function ($q) use ($request) {
//                $q->where('status', $request->contract_status);
//            });
//        }
//
//        // Get filtered results
//        $vehicleRents = $query->paginate(10);
//
//        // Return to view with results
//        return view('admin.crud.reports.vehicleReport._daily-vehicle-movement-Form', compact('vehicleRents'));
//    }

}
