<?php

namespace App\Http\Controllers\Admin\Maintenance;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\MaintenancePurchaseRequest;
use App\Models\MaintenancePurchase;
use App\Models\Supplier;
use Illuminate\Http\Request;

class MaintenancePurchaseController extends Controller
{
    public $search = 'maintenancePurchase';
    public $resource = ('maintenance-purchase.maintenance_purchase');
    public $route = 'maintenancePurchases';
    public $permission = 'add_maintenance_purchase';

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
        $maintenancePurchases = MaintenancePurchase::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.maintenance-purchase._table', compact('maintenancePurchases'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        return view('admin.crud.maintenance-purchase._create',compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MaintenancePurchaseRequest $request)
    {
        MaintenancePurchase::query()->create($request->all());
        return redirect()->route('dashboard.maintenancePurchases.index')->with('success', __('maintenance-purchase.add_message'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $maintenancePurchase = MaintenancePurchase::query()->find($id);
        $selectedSupplier = $maintenancePurchase->supplier_id;
        $suppliers = Supplier::all();
        return view('admin.crud.maintenance-purchase._edit',compact('maintenancePurchase',
            'selectedSupplier','suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $input =  $request->validate(
            [
                'supplier_id'=>'required',
                'tax_number'=>'required',
                'supplier_phone'=>'required',
                'supplier_address'=>'required',
                'type_of_Purchase'=>'required',
            ],
            [
                'supplier_id.required'=>'هضا الحقل مطلوب ادخاله',
                'tax_number.required'=>'هضا الحقل مطلوب ادخاله',
                'supplier_phone.required'=>'هضا الحقل مطلوب ادخاله',
                'supplier_address.required'=>'هضا الحقل مطلوب ادخاله',
                'type_of_Purchase.required'=>'هضا الحقل مطلوب ادخاله',
            ]
        );
        $maintenancePurchase = MaintenancePurchase::query()->find($id);
        $maintenancePurchase->update($input);
        return redirect()->route('dashboard.maintenancePurchases.index')->with('success', __('maintenance-purchase.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        MaintenancePurchase::query()->find($id)->delete();
        return redirect()->route('dashboard.maintenancePurchases.index')->with('success', __('maintenance-purchase.delete_message'));
    }

    public function search(Request $request)
    {
        $query = MaintenancePurchase::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $maintenancePurchases = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.maintenance-purchase._table', compact('maintenancePurchases'));
    }
}
