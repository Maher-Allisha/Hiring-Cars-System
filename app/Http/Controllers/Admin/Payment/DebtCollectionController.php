<?php

namespace App\Http\Controllers\Admin\Payment;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\Receipt;
use App\Models\User;
use Illuminate\Http\Request;

class DebtCollectionController extends Controller
{
    public $search = 'debtCollection';
    public $resource = ('dept-receipt.dept_receipt');
    public $route = 'debtCollections';
    public $permission = 'add_debt_collection';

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
        $debtCollections = Receipt::query()->where('pay_now_or_later','=','pay_later')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.paymentCrud.debt-receipt._table', compact('debtCollections'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $debtCollection = Receipt::query()->find($id);
        return view('admin.crud.paymentCrud.debt-receipt._show',compact('debtCollection'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $debtCollection = Receipt::query()->find($id);
        $users = User::all();
        $selectedUser = $debtCollection->user_id;
        return view('admin.crud.paymentCrud.debt-receipt._edit',compact('debtCollection','users','selectedUser'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $debtCollection = Receipt::query()->find($id);
        $debtCollection->update($request->all());
        return redirect()->route('dashboard.debtCollections.index')->with('success', __('dept-receipt.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Receipt::query()->find($id)->delete();
        return redirect()->route('dashboard.debtCollections.index')->with('success', __('dept-receipt.delete_message'));
    }

    public function search(Request $request)
    {
        $query = Receipt::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $debtCollections = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.paymentCrud.debt-receipt._table', compact('debtCollections'));
    }
}
