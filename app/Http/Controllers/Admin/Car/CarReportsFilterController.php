<?php

namespace App\Http\Controllers\Admin\Car;

use App\Exports\CarsExport;
use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\VehicleRent;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CarReportsFilterController extends Controller
{
    public $search = 'report';
    public $resource = ('reports.report');
    public $route = 'reports';
    public $import = 'import';


    public function __construct()
    {
        view()->share('item', $this->resource);
        view()->share('search', $this->search);
        view()->share('route', $this->route);
        view()->share('import', $this->import);
    }

    public function reportFilterForm()
    {
        $vehicleRent = VehicleRent::all();
        return view('admin.crud.reports._form-report',compact('vehicleRent'));
    }

    public function reportFilter(Request $request)
    {
        if (!$request->filled('car_id') && !$request->filled('status') && !$request->filled('start_rent_date') && !$request->filled('expired_rent_date')) {
            // Redirect back with an error message if all fields are empty
            return redirect()->back()->withErrors([
                'filter_error' => __('reports.enter_filter_criteria'),  // Customize the message in your translation files
            ]);
        }
        // Initialize the query
        $query = Car::query();
        // If the user has entered a vehicle number, filter by that number
        if ($request->filled('car_id')) {
            $cars = $query->where('id', $request->car_id)->paginate(1);
            return view('admin.crud.reports._form-report', compact('cars'));
        }
        // If the user enters a vehicle status that is not 'rented'
        elseif ($request->filled('status') && $request->status != \App\Models\Car::STATUS_RENTED) {
            $cars = $query->where('status', $request->status)->paginate(3);
            return view('admin.crud.reports._form-report', compact('cars'));
        }
        // If the status is 'rented', both start and end rent dates must be provided
        elseif ($request->filled('status') && $request->status == \App\Models\Car::STATUS_RENTED) {
            if ($request->filled('start_rent_date') && $request->filled('expired_rent_date')) {
                $query->whereHas('rents', function ($q) use ($request) {
                    $q->where('start_rent_date', $request->start_rent_date)
                        ->where('expired_rent_date', $request->expired_rent_date);
                });
            } else {
                // If dates are not provided, show an error
                return redirect()->back()->withErrors([
                    'start_rent_date' => __('reports.enter_start_rent_date'),
                    'expired_rent_date' => __('reports.enter_expired_rent_date'),
                ]);
            }
        }

        // Paginate the results after building the query
        $cars = $query->paginate(10);

        // Return the view with filtered cars
        return view('admin.crud.reports._form-report', compact('cars'));
    }


    public function export()
    {
        return Excel::download(new CarsExport, 'cars.xlsx');
    }

}
