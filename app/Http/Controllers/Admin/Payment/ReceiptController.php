<?php

namespace App\Http\Controllers\Admin\Payment;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReceiptRequest;
use App\Models\Contract;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Http\Request;

class ReceiptController extends Controller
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
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $receipts = Receipt::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.paymentCrud.receipt._table', compact('receipts'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('admin.crud.paymentCrud.receipt._create',compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReceiptRequest $request)
    {
        $contract = Contract::query()->where('id',$request->contract_id)->first();
        $user_id = $contract->vehicleRent->user_id;

        $receipt = Receipt::query()->create([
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
        ]);
//        Receipt::query()->create($request->all());
        return redirect()->route('dashboard.receipts.index')->with('success', __('receipt.add_message'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $receipt = Receipt::query()->find($id);
        return view('admin.crud.paymentCrud.receipt._show',compact('receipt'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $receipt = Receipt::query()->find($id);
        $users = User::all();
        $selectedUser = $receipt->user_id;
        return view('admin.crud.paymentCrud.receipt._edit',compact('receipt','users','selectedUser'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReceiptRequest $request, string $id)
    {
        $receipt = Receipt::query()->find($id);
        $receipt->update($request->all());
        return redirect()->route('dashboard.receipts.index')->with('success', __('receipt.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Receipt::query()->find($id)->delete();
        return redirect()->route('dashboard.receipts.index')->with('success', __('receipt.delete_message'));
    }

    public function search(Request $request)
    {
        $query = Receipt::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $receipts = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.paymentCrud.receipt._table', compact('receipts'));
    }

}
