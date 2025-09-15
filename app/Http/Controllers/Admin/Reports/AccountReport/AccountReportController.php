<?php

namespace App\Http\Controllers\Admin\Reports\AccountReport;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\CustomerFollowUp;
use App\Models\VehicleRent;
use Illuminate\Http\Request;

class AccountReportController extends Controller
{
// 1
    public function vehicleRevenueExpensesForm()
    {
        return view('admin.crud.reports.accountReport._vehicle-revenue-and-expenses');
    }


    public function vehicleRevenueExpensesResult(Request $request)
    {
        $query = CustomerFollowUp::query();

        // Filter by Start Date
        if ($request->filled('start_date')) {
            $query->whereHas('contract.vehicleRent', function ($q) use ($request) {
                $q->whereDate('start_rent_date', '<=', $request->start_date);
            });
        }

        // Filter by Expired Date
        // Filter by Expired Date (Using Contract → VehicleRent relationship)
        if ($request->filled('expired_date')) {
            $query->whereHas('contract.vehicleRent', function ($q) use ($request) {
                $q->whereDate('expired_rent_date', '>=', $request->expired_date);
            });
        }

        // Filter by Branch ID (Multiple Selection)
        if ($request->has('branch_id') && !in_array('all', $request->branch_id)) {
            $query->whereHas('contract.vehicleRent.car.branch', function ($q) use ($request) {
                $q->whereIn('id', $request->branch_id);
            });
        }

        // Filter by Car ID (Multiple Selection)
        if ($request->has('car_id') && !in_array('all', $request->car_id)) {
            $query->whereHas('contract.vehicleRent.car', function ($q) use ($request) {
                $q->whereIn('id', $request->car_id);
            });
        }

        // Execute the Query
        $customerFollowUPs = $query->paginate(10);

        return view('admin.crud.reports.accountReport._vehicle-revenue-and-expenses', compact('customerFollowUPs'));
    }

    public function contractForm()
    {
        return view('admin.crud.reports.accountReport._contract-report');
    }

    public function contractResult(Request $request)
    {
        // Define filter fields
        $filters = ['start_date', 'expired_date', 'branch_id', 'user_id', 'identity_number', 'contract_status'];
        $allValues = ['All', 'الكل'];

        // Check if all filter values are 'All' or 'الكل'
        $allSelected = collect($request->only($filters))->every(function ($value) use ($allValues) {
            return empty($value) || in_array($value, $allValues);
        });

        if ($allSelected) {
            // If all filters are empty or 'All'/'الكل', return all contracts with pagination
            $contracts = Contract::with(['vehicleRent.car.branch', 'vehicleRent.user'])->paginate(10);
        } else {
            // Start query with relationships
            $query = Contract::with(['vehicleRent.car.branch', 'vehicleRent.user']);

            // Filter by Start Date (Lease)
            if ($request->filled('start_date') && !in_array($request->start_date, $allValues)) {
                $query->whereHas('vehicleRent', function ($q) use ($request) {
                    $q->where('start_rent_date', '<=', $request->start_date);
                });
            }

            // Filter by Expired Date (Lease)
            if ($request->filled('expired_date') && !in_array($request->expired_date, $allValues)) {
                $query->whereHas('vehicleRent', function ($q) use ($request) {
                    $q->where('expired_rent_date', '>=', $request->expired_date);
                });
            }

            // Filter by Branch
            if ($request->filled('branch_id') && !in_array($request->branch_id, $allValues)) {
                $query->whereHas('vehicleRent.car', function ($q) use ($request) {
                    $q->whereIn('branch_id', (array) $request->branch_id);
                });
            }

            // Filter by User (Agent Name)
            if ($request->filled('user_id') && !in_array($request->user_id, $allValues)) {
                $query->whereHas('vehicleRent.user', function ($q) use ($request) {
                    $q->where('user_id', $request->user_id);
                });
            }



            // Filter by Identity Number
            if ($request->filled('identity_number') && !in_array($request->identity_number, $allValues)) {
                $query->whereHas('vehicleRent.user', function ($q) use ($request) {
                    $q->where('user_id', $request->identity_number);
                });
            }

            // Filter by Contract Status
            if ($request->filled('contract_status') && !in_array($request->contract_status, $allValues)) {
                $query->where('status', $request->contract_status);
            }

            // Get filtered results
            $contracts = $query->paginate(10);
        }

        // Return to view with results
        return view('admin.crud.reports.accountReport._contract-report', compact('contracts'));
    }

    public function dailyMovementForm()
    {
        return view('admin.crud.reports.accountReport._daily-movement');
    }

    public function dailyMovementResult(Request $request)
    {
        // Define filter fields
        $filters = ['start_date', 'expired_date', 'branch_id', 'optional_payment_way'];
        $allValues = ['All', 'الكل'];

        // Check if all filter values are 'All' or 'الكل'
        $allSelected = collect($request->only($filters))->every(function ($value) use ($allValues) {
            return empty($value) || in_array($value, $allValues);
        });

        if ($allSelected) {
            // If all filters are empty or 'All'/'الكل', return all contracts with pagination
            $vehicleRents = VehicleRent::with(['car.branch', 'user'])->paginate(10);
        } else {
            // Start query with relationships
            $query = VehicleRent::with(['car.branch', 'user']);

            // Filter by Start Date (Lease)
            if ($request->filled('start_date') && !in_array($request->start_date, $allValues)) {
                $query->where('start_rent_date', '<=', $request->start_date);
            }

            // Filter by Expired Date (Lease)
            if ($request->filled('expired_date') && !in_array($request->expired_date, $allValues)) {
                $query->where('expired_rent_date', '>=', $request->expired_date);
            }

            // Filter by Branch
            if ($request->filled('branch_id') && !in_array($request->branch_id, $allValues)) {
                $query->whereHas('car', function ($q) use ($request) {
                    $q->whereIn('branch_id', (array) $request->branch_id);
                });
            }

            // Filter by Expired Date (Lease)
            if ($request->filled('optional_payment_way') && !in_array($request->optional_payment_way, $allValues)) {
                $query->where('optional_payment_way', $request->optional_payment_way);
            }

            // Get filtered results
            $vehicleRents = $query->paginate(10);
        }

        return view('admin.crud.reports.accountReport._daily-movement', compact('vehicleRents'));
    }

}
