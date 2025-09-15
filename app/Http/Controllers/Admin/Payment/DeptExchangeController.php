<?php

namespace App\Http\Controllers\Admin\Payment;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\Exchange;
use App\Models\User;
use Illuminate\Http\Request;

class DeptExchangeController extends Controller
{
    public $search = 'debtExchange';
    public $resource = ('debt-exchange.debt_exchange');
    public $route = 'debtExchanges';
    public $permission = 'add_debt_exchange';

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
        $debtExchanges = Exchange::query()->where('pay_now_or_later','=','pay_later')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.paymentCrud.debt-exchange._table', compact('debtExchanges'));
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
        $debtExchange = Exchange::query()->find($id);
        return view('admin.crud.paymentCrud.debt-exchange._show',compact('debtExchange'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $debtExchange = Exchange::query()->find($id);
        $users = User::all();
        $selectedUser = $debtExchange->user_id;
        return view('admin.crud.paymentCrud.debt-exchange._edit',compact('debtExchange','users','selectedUser'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $debtExchange = Exchange::query()->find($id);
        $debtExchange->update($request->all());
        return redirect()->route('dashboard.debtExchanges.index')->with('success', __('debt-exchange.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Exchange::query()->find($id)->delete();
        return redirect()->route('dashboard.debtExchanges.index')->with('success', __('debt-exchange.delete_message'));
    }

    public function search(Request $request)
    {
        $query = Exchange::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $debtExchanges = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.paymentCrud.debt-exchange._table', compact('debtExchanges'));
    }
}
