<?php

namespace App\Http\Controllers\Admin\Payment;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ExchangeRequest;
use App\Models\Exchange;
use App\Models\User;
use Illuminate\Http\Request;

class ExchangeController extends Controller
{
    public $search = 'exchange';
    public $resource = ('exchange.exchange');
    public $route = 'exchanges';
    public $permission = 'add_exchange_bonds';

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
        $exchanges = Exchange::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.paymentCrud.exchange._table', compact('exchanges'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        return view('admin.crud.paymentCrud.exchange._create',compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ExchangeRequest $request)
    {
        Exchange::query()->create($request->all());
        return redirect()->route('dashboard.exchanges.index')->with('success', __('exchange.add_message'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $exchange = Exchange::query()->find($id);
        return view('admin.crud.paymentCrud.exchange._show',compact('exchange'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $exchange = Exchange::query()->find($id);
        $users = User::all();
        $selectedUser = $exchange->user_id;
        return view('admin.crud.paymentCrud.exchange._edit',compact('exchange','users','selectedUser'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ExchangeRequest $request, string $id)
    {
        $exchange = Exchange::query()->find($id);
        $exchange->update($request->all());
        return redirect()->route('dashboard.exchanges.index')->with('success', __('exchange.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Exchange::query()->find($id)->delete();
        return redirect()->route('dashboard.exchanges.index')->with('success', __('exchange.delete_message'));
    }

    public function search(Request $request)
    {
        $query = Exchange::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $exchanges = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.paymentCrud.exchange._table', compact('exchanges'));
    }
}
