<?php

namespace App\Http\Controllers\Admin;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\InvestorManagement;
use Illuminate\Http\Request;

class InvestorManagementController extends Controller
{
    public $search = 'investorManagement';
    public $resource = ('investor-management.investor');
    public $route = 'investorManagements';
    public $permission = 'add_investor';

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
        $investorManagements = InvestorManagement::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.investor-management._table',compact('investorManagements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.investor-management._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
        ]);
        InvestorManagement::query()->create([
            'name'=>$request->name,
        ]);
        return redirect()->route('dashboard.investorManagements.index')->with('success', __('investor-management.add_message'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Find the investor by ID
        $investor = InvestorManagement::with(['cars.carType', 'cars.carModel'])->findOrFail($id);

        // Get the cars with their type and model
        $cars = $investor->cars;;
        return view('admin.crud.investor-management._show',compact('investor','cars'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $investorManagement = InvestorManagement::query()->find($id);
        return view('admin.crud.investor-management._edit',compact('investorManagement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'=>'required',
        ]);
        $investorManagement = InvestorManagement::query()->find($id);
        $investorManagement->update($request->all());
        return redirect()->route('dashboard.investorManagements.index')->with('success', __('investor-management.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        InvestorManagement::query()->find($id)->delete();
        return redirect()->route('dashboard.investorManagements.index')->with('success', __('investor-management.delete_message'));
    }

    public function search(Request $request)
    {
        $query = InvestorManagement::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $investorManagements = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.investor-management._table', compact('investorManagements'));
    }
}
