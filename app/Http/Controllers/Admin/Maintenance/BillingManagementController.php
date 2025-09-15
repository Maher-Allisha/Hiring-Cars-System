<?php

namespace App\Http\Controllers\Admin\Maintenance;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BillingManagementRequest;
use App\Models\BillingManagement;
use App\Models\MaintenancePurchase;
use App\Models\Setting;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BillingManagementController extends Controller
{
    public $search = 'billingManagement';
    public $resource = ('bill.bill');
    public $route = 'billingManagements';
    public $permission = 'add_billing';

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
        $billingManagements = BillingManagement::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.billing-management._table',compact('billingManagements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $maintenancePurchases = MaintenancePurchase::all();
        $suppliers = Supplier::all();
        $setting_purchase_tax_rate = Setting::query()->where('id','=','1')->first();
        return view('admin.crud.billing-management._create',
                    compact('maintenancePurchases','setting_purchase_tax_rate', 'suppliers'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BillingManagementRequest $request)
    {
        // Create a new BillingManagement entry
        $billingManagement = new BillingManagement();
        $billingManagement->invoice_number = $request->input('invoice_number');
        $billingManagement->invoice_date = $request->input('invoice_date');
        $billingManagement->amount_before_tax = $request->input('amount_before_tax');
        $billingManagement->tax_percentage = $request->input('tax_percentage');
        $billingManagement->total_after_tax = $request->input('total_after_tax');
        $billingManagement->supplier_tax_number = $request->input('supplier_tax_number');
        $billingManagement->purchase_quantity = $request->input('purchase_quantity');
        $billingManagement->supplier_id = $request->input('supplier_id');
        // Save the billing management entry
        $billingManagement->save();
        // Attach maintenance purchases to the billing management
        $billingManagement->maintenancePurchases()->attach($request->input('maintenancePurchases'));

        return redirect()->route('dashboard.billingManagements.index')
            ->with('success', 'تم إضافة الفاتورة بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $billingManagement =BillingManagement::query()->find($id);
        return view('admin.crud.billing-management._show',compact('billingManagement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $billingManagement = BillingManagement::query()->find($id);
        $maintenancePurchases = MaintenancePurchase::all();
        $suppliers = Supplier::all();
        $selectedSupplier = $billingManagement->supplier_id;
        $setting_purchase_tax_rate = Setting::query()->where('id','=','1')->first();
        return view('admin.crud.billing-management._edit',
            compact('billingManagement','maintenancePurchases','suppliers',
                             'selectedSupplier','setting_purchase_tax_rate'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BillingManagementRequest $request, $id)
    {
        // Find the existing BillingManagement entry
        $billingManagement = BillingManagement::findOrFail($id);

        // Update the billing management entry with the new data
        $billingManagement->invoice_number = $request->input('invoice_number');
        $billingManagement->invoice_date = $request->input('invoice_date');
        $billingManagement->amount_before_tax = $request->input('amount_before_tax');
        $billingManagement->tax_percentage = $request->input('tax_percentage');
        $billingManagement->total_after_tax = $request->input('total_after_tax');
        $billingManagement->supplier_tax_number = $request->input('supplier_tax_number');
        $billingManagement->purchase_quantity = $request->input('purchase_quantity');
        $billingManagement->supplier_id = $request->input('supplier_id');

        // Save the updated billing management entry
        $billingManagement->save();

        // Sync maintenance purchases with the billing management
        $billingManagement->maintenancePurchases()->sync($request->input('maintenancePurchases'));

        return redirect()->route('dashboard.billingManagements.index')
            ->with('success', 'تم تحديث الفاتورة بنجاح.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        BillingManagement::query()->find($id)->delete();
        return redirect()->route('dashboard.billingManagements.index')->with('success', 'تم حذف فاتورة بنجاح');
    }

    public function search(Request $request)
    {
        $query = BillingManagement::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $billingManagements = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.billing-management._table', compact('billingManagements'));
    }

    public function getExitTaxNumber(Request $request)
    {
        $supplierId = $request->supplier_id;

        // Find the latest rent record for the selected car
        $tax_number = MaintenancePurchase::query()->where('supplier_id', $supplierId)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($tax_number) {
            return response()->json(['supplier_tax_number' => $tax_number->tax_number]);
        } else {
            return response()->json(['supplier_tax_number' => ''], 404);
        }
    }
}
