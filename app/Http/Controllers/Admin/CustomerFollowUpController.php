<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerFollowRequest;
use App\Models\Contract;
use App\Models\CustomerFollowUp;
use App\Models\Receipt;
use Illuminate\Http\Request;

class CustomerFollowUpController extends Controller
{

    public $search = 'receipt';
    public $resource = ('receipt.receipt');
    public $route = 'receipts';
    public $permission = 'add_receipt';

    public function __construct()
    {
        view()->share('item', $this->resource);
        view()->share('search', $this->search);
        view()->share('route', $this->route);
        view()->share('permission', $this->permission);
    }
    public function indexCustomerFollow()
    {
        $customerFollowUps = CustomerFollowUp::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.customer-fallow._table-customer-fallow', compact('customerFollowUps'));
    }

    public function createCustomerFollow($id)
    {
        $contract = Contract::query()->find($id);
        return view('admin.crud.customer-fallow._create-customer-fallow',compact('contract'));
    }

    public function storeCustomerFollow(CustomerFollowRequest $request)
    {
        $contract = Contract::query()->where('id',$request->contract_id)->first();
        $user_id = is_null($contract->vehicle_rent_id) ? $contract->companyRent->user_id : $contract->vehicleRent->user_id;

        $customerFollowUp = CustomerFollowUp::query()->create(
            [
            'user_id' => $user_id,
            'contract_id' => $request->contract_id,
            'employee_name' => $request->employee_name,
            'communication_type' => $request->communication_type,
            'communication_date' => $request->communication_date,
            'payment_date' => $request->payment_date,
            'customer_response' => $request->customer_response,
            'paid' => $request->has('paid') ? true : false,
            'payment_type' => $request->payment_type ?? null,
            'payment_amount_for_violations_fines' => $request->payment_amount_for_violations_fines ?? null,
            'payment_amount_added_last_payment' => $request->payment_amount_added_last_payment ?? null,
            'notes' => $request->notes,

        ]
        );
        $contract['amount_paid_for_now'] = $contract->amount_paid_for_now + $request->payment_amount_added_last_payment ;

        if($customerFollowUp->payment_type === 'Traffic violations')
        { $contract['traffic_violations'] = $contract->traffic_violations + $request->payment_amount_for_violations_fines ; }

        if($customerFollowUp->payment_type === 'fines')
        { $contract['fines'] = $contract->fines + $request->payment_amount_for_violations_fines ; }

        $contract->save();
        Receipt::query()->create([
            'user_id' => $user_id,
            'contract_id' => $request->contract_id,
            'employee_name' => $request->employee_name,
            'communication_type' => $request->communication_type,
            'communication_date' => $request->communication_date,
            'payment_date' => $request->payment_date,
            'customer_response' => $request->customer_response,
            'paid' => $request->has('paid') ? true : false,
            'payment_type' => $request->payment_type ?? null,
            'payment_amount' => $request->payment_amount ?? null,
            'notes' => $request->notes,

        ]); // for every CustomerFollowUp create a new Receipt
        return redirect()->route('dashboard.contracts.show',$customerFollowUp->contract_id)->with('success', __('receipt.add_message'));
    }
}
