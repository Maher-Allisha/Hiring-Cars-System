<?php

namespace App\Http\Controllers\Admin\Maintenance;

use App\Helper\SearchHelper;
use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public $search = 'supplier';
    public $resource = ('supplier.supplier');
    public $route = 'suppliers';
    public $permission = 'add_supplier';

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
        $suppliers = Supplier::query()->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.crud.supplier._table', compact('suppliers'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.supplier._create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(['name'=>'required']);
        Supplier::query()->create([
            'name'=>$request->name
        ]);
        return redirect()->route('dashboard.suppliers.index')->with('success', __('supplier.add_message'));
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
        $supplier = Supplier::query()->find($id);
        return view('admin.crud.supplier._edit',compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(['name'=>'required']);
        $supplier = Supplier::query()->find($id);
        $supplier->update($request->all());
        return redirect()->route('dashboard.suppliers.index')->with('success', __('supplier.update_message'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Supplier::query()->find($id)->delete();
        return redirect()->route('dashboard.suppliers.index')->with('success', __('supplier.delete_message'));
    }

    public function search(Request $request)
    {
        $query = Supplier::query();
        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            SearchHelper::search($query, $searchTerm);
        }
        $suppliers = $query->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.crud.supplier._table', compact('suppliers'));
    }
}
